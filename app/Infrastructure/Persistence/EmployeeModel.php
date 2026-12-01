<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

// Le Model Eloquent reste ICI, dans l'infrastructure : le domaine ne le voit jamais
class EmployeeModel extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'department', 'position', 'archived',
    ];

    protected $casts = ['archived' => 'boolean'];
}
