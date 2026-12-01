<?php
declare(strict_types=1);

// Tests du cœur métier : aucun Laravel, aucune base de données.
// Lancer depuis la racine du projet :  php tests/core.php

spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) require $file;
    }
});

use App\Application\{ArchiveEmployee, CreateEmployee, SearchEmployees};
use App\Domain\Employee\{DuplicateEmail, InvalidPhoneNumber};
use App\Infrastructure\Persistence\InMemoryEmployeeRepository;

$failed = 0;
function check(string $name, callable $fn): void
{
    global $failed;
    try { $fn(); echo "[ok]     $name\n"; }
    catch (Throwable $e) { $failed++; echo "[ÉCHEC] $name : {$e->getMessage()}\n"; }
}
function assertSame(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException('attendu ' . var_export($expected, true) . ', obtenu ' . var_export($actual, true));
    }
}
function expectError(string $class, callable $fn): void
{
    try { $fn(); } catch (Throwable $e) {
        if ($e instanceof $class) return;
        throw new RuntimeException('mauvaise erreur : ' . $e::class);
    }
    throw new RuntimeException("$class attendue, rien levé");
}
function create(InMemoryEmployeeRepository $repo, string $email = 'ada@bbit.cm', string $phone = '699123456', string $dept = 'Dev', string $first = 'Ada')
{
    return (new CreateEmployee($repo))->execute($first, 'Nkou', $email, $phone, $dept, 'Développeuse');
}

check('création : téléphone normalisé en +237', function () {
    $e = create(new InMemoryEmployeeRepository(), phone: '6 99 12 34 56');
    assertSame('+237699123456', $e->phone->value);
});
check('création : email mis en minuscules', function () {
    $e = create(new InMemoryEmployeeRepository(), email: 'ADA@BBIT.CM');
    assertSame('ada@bbit.cm', $e->email->value);
});
check('un email déjà utilisé est refusé', function () {
    $repo = new InMemoryEmployeeRepository();
    create($repo);
    expectError(DuplicateEmail::class, fn () => create($repo));
});
check('un numéro invalide est refusé', function () {
    expectError(InvalidPhoneNumber::class, fn () => create(new InMemoryEmployeeRepository(), phone: '12345'));
});
check('la recherche filtre par nom et par département', function () {
    $repo = new InMemoryEmployeeRepository();
    create($repo, 'ada@bbit.cm', '699123456', 'Dev', 'Ada');
    create($repo, 'paul@bbit.cm', '677000111', 'RH', 'Paul');
    $search = new SearchEmployees($repo);
    assertSame(1, count($search->execute('paul')));
    assertSame(1, count($search->execute(null, 'Dev')));
    assertSame(2, count($search->execute()));
});
check('un employé archivé disparaît de la recherche par défaut', function () {
    $repo = new InMemoryEmployeeRepository();
    $e = create($repo);
    (new ArchiveEmployee($repo))->execute($e->id);
    $search = new SearchEmployees($repo);
    assertSame(0, count($search->execute()));
    assertSame(1, count($search->execute(null, null, true)));
});

echo $failed === 0 ? "\nTous les tests passent.\n" : "\n$failed test(s) en échec.\n";
exit($failed === 0 ? 0 : 1);
