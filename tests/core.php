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

use App\Application\{ArchiveEmployee, CreateDepartment, CreateEmployee, DeleteDepartment, DeleteEmployee,
    SearchEmployees, UnarchiveEmployee, UpdateEmployee};
use App\Domain\Department\{DepartmentInUse, DuplicateDepartment, UnknownDepartment};
use App\Domain\Employee\{DuplicateEmail, EmployeeNotArchived, InvalidPhoneNumber};
use App\Infrastructure\Persistence\{InMemoryDepartmentRepository, InMemoryEmployeeRepository};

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

// Un faux monde propre : dépôts en mémoire, avec quelques départements de départ
function world(): array
{
    $emps = new InMemoryEmployeeRepository();
    $deps = new InMemoryDepartmentRepository();
    $createDep = new CreateDepartment($deps);
    foreach (['Dev', 'RH', 'Management'] as $name) $createDep->execute($name);
    return [$emps, $deps];
}
function create(array $w, string $email = 'ada@bbit.cm', string $phone = '699123456', string $dept = 'Dev', string $first = 'Ada')
{
    return (new CreateEmployee($w[0], $w[1]))->execute($first, 'Nkou', $email, $phone, $dept, 'Développeuse');
}

check('création : téléphone normalisé en +237', function () {
    $e = create(world(), phone: '6 99 12 34 56');
    assertSame('+237699123456', $e->phone->value);
});
check('création : email mis en minuscules', function () {
    $e = create(world(), email: 'ADA@BBIT.CM');
    assertSame('ada@bbit.cm', $e->email->value);
});
check('un email déjà utilisé est refusé', function () {
    $w = world();
    create($w);
    expectError(DuplicateEmail::class, fn () => create($w));
});
check('un numéro invalide est refusé', function () {
    expectError(InvalidPhoneNumber::class, fn () => create(world(), phone: '12345'));
});
check('un département inconnu est refusé', function () {
    expectError(UnknownDepartment::class, fn () => create(world(), dept: 'Cuisine'));
});
check('le département est retrouvé sans tenir compte de la casse', function () {
    $e = create(world(), dept: 'rh');
    assertSame('RH', $e->department);
});
check('la recherche filtre par nom et par département', function () {
    $w = world();
    create($w, 'ada@bbit.cm', '699123456', 'Dev', 'Ada');
    create($w, 'paul@bbit.cm', '677000111', 'RH', 'Paul');
    $search = new SearchEmployees($w[0]);
    assertSame(1, count($search->execute('paul')));
    assertSame(1, count($search->execute(null, 'Dev')));
    assertSame(2, count($search->execute()));
});
check('modifier un employé change ses informations', function () {
    $w = world();
    $e = create($w);
    $u = (new UpdateEmployee($w[0], $w[1]))->execute($e->id, 'Ada', 'Nkou', 'ada@bbit.cm', '677000111', 'Management', 'Cheffe');
    assertSame('Cheffe', $u->position);
    assertSame('Management', $u->department);
    assertSame('+237677000111', $u->phone->value);
});
check("modifier refuse l'email d'un autre employé, mais pas le sien", function () {
    $w = world();
    $ada = create($w);
    create($w, 'paul@bbit.cm', '677000111', 'RH', 'Paul');
    $update = new UpdateEmployee($w[0], $w[1]);
    $update->execute($ada->id, 'Ada', 'Nkou', 'ada@bbit.cm', '699123456', 'Dev', 'Dev');
    expectError(DuplicateEmail::class, fn () => $update->execute($ada->id, 'Ada', 'Nkou', 'paul@bbit.cm', '699123456', 'Dev', 'Dev'));
});
check('un employé archivé disparaît de la recherche, puis revient une fois désarchivé', function () {
    $w = world();
    $e = create($w);
    (new ArchiveEmployee($w[0]))->execute($e->id);
    $search = new SearchEmployees($w[0]);
    assertSame(0, count($search->execute()));
    assertSame(1, count($search->execute(null, null, true)));
    (new UnarchiveEmployee($w[0]))->execute($e->id);
    assertSame(1, count($search->execute()));
});
check('on ne supprime qu\'un employé archivé', function () {
    $w = world();
    $e = create($w);
    $delete = new DeleteEmployee($w[0]);
    expectError(EmployeeNotArchived::class, fn () => $delete->execute($e->id));
    (new ArchiveEmployee($w[0]))->execute($e->id);
    $delete->execute($e->id);
    assertSame(null, $w[0]->findById($e->id));
});
check('un département en double est refusé', function () {
    $w = world();
    expectError(DuplicateDepartment::class, fn () => (new CreateDepartment($w[1]))->execute(' rh '));
});
check('un département qui a des employés ne peut pas être supprimé', function () {
    $w = world();
    create($w, dept: 'Dev');
    $dev = $w[1]->findByName('Dev');
    $rh = $w[1]->findByName('RH');
    $delete = new DeleteDepartment($w[1], $w[0]);
    expectError(DepartmentInUse::class, fn () => $delete->execute($dev->id));
    $delete->execute($rh->id);
    assertSame(null, $w[1]->findByName('RH'));
});

echo $failed === 0 ? "\nTous les tests passent.\n" : "\n$failed test(s) en échec.\n";
exit($failed === 0 ? 0 : 1);
