# Symfony Services and Dependency Injection: Autowiring 🧰

![Symfony Services and Dependency Injection: Autowiring](cover.png)

> How the Symfony service container works: autowiring, interfaces, scalar arguments, tagged services and decoration with examples.

📖 Read on the blog: [blog.zimin.dev/symfony-services-dependency-injection-autowiring](https://blog.zimin.dev/symfony-services-dependency-injection-autowiring/)

▶️ Live demo: [zimindev.github.io/blog-symfony-services](https://zimindev.github.io/blog-symfony-services/)

Hi, friends! In Symfony almost everything is a service: a class that does one job. You write in the constructor what you need, and the container creates and passes it. No `new` by hand and no global variables.

```php
<?php
namespace App;

interface Payment
{
    public function pay(int $sum): string;
}

class CardPayment implements Payment
{
    public function pay(int $sum): string { return "💳 Paid $sum by card"; }
}

class Discount
{
    public function apply(int $sum): int { return $sum > 1000 ? (int) ($sum * 0.9) : $sum; }
}

class Checkout
{
    public function __construct(private Payment $payment, private Discount $discount) {}

    public function finish(int $sum): string
    {
        return $this->payment->pay($this->discount->apply($sum));
    }
}

$checkout = service(Checkout::class);
echo $checkout->finish(300), "\n";
echo $checkout->finish(2000), "\n";

echo 'The same object: ';
var_dump($checkout === service(Checkout::class));
```

We did not tell anyone that `Checkout` needs `CardPayment`. The container saw the type `Payment` and the only class that implements it.

The helper `service()` exists only in the demo. In a project ask for the service in a constructor or in a controller method:

```php
#[Route('/pay', methods: ['POST'])]
public function pay(Checkout $checkout): Response
{
    return new Response($checkout->finish(300));
}
```

## Where it is set up

`config/services.yaml`:

```yaml
services:
    _defaults:
        autowire: true
        autoconfigure: true

    App\:
        resource: '../src/'
```

- `autowire`: looks at the types in constructors and passes the services.
- `autoconfigure`: if a class is a command, a listener or a Twig extension, connects it by itself.

Three lines, and every class in `src` is a service. The ones nobody uses are thrown out when the container is built.

## Strings and numbers

The container cannot guess a string. Tell it with an attribute:

```php
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class Uploader
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/uploads')]
        private string $folder,
        #[Autowire(env: 'BANK_KEY')]
        private string $key,
    ) {}
}
```

## Two classes with one interface

```php
use Symfony\Component\DependencyInjection\Attribute\{AsAlias, Target};

#[AsAlias(Payment::class)]          // the main one
class CardPayment implements Payment { }

class CashPayment implements Payment { }
```

Without `#[AsAlias]` Symfony will honestly say that there are two candidates and it does not know which one to take.

## All the services of one kind

```php
use Symfony\Component\DependencyInjection\Attribute\{AutoconfigureTag, AutowireIterator};

#[AutoconfigureTag]
interface Report { public function name(): string; }

final class ReportPage
{
    /** @param iterable<Report> $reports */
    public function __construct(#[AutowireIterator(Report::class)] private iterable $reports) {}
}
```

Add a new report class, and it will appear on the page without changes in other places.

## Wrap someone else's service

```php
#[AsDecorator(Payment::class)]
class LoggedPayment implements Payment
{
    public function __construct(private Payment $inner, private LoggerInterface $logger) {}

    public function pay(int $sum): string
    {
        $this->logger->info('Payment', ['sum' => $sum]);

        return $this->inner->pay($sum);
    }
}
```

Everyone who asks for `Payment` now gets the version with a log.

## What is not a service

Entities, DTOs, messages and events: they hold data and there are many of them. Create them with `new`.

## Look inside

```bash
php bin/console debug:container Checkout
php bin/console debug:autowiring log      # search by a word
php bin/console lint:container            # are all the types right
```

Read more: [The service container](https://symfony.com/doc/current/service_container.html) in the documentation.

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Symfony application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-symfony-playground](https://github.com/zimindev/blog-symfony-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-intro.php](examples/02-intro.php)
- [03-where-it-is-set-up.yaml](examples/03-where-it-is-set-up.yaml)
- [04-strings-and-numbers.php](examples/04-strings-and-numbers.php)
- [05-two-classes-with-one-interface.php](examples/05-two-classes-with-one-interface.php)
- [06-all-the-services-of-one-kind.php](examples/06-all-the-services-of-one-kind.php)
- [07-wrap-someone-elses-service.php](examples/07-wrap-someone-elses-service.php)
- [08-look-inside.sh](examples/08-look-inside.sh)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
