<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdatePermissionForDeveloper extends Command
{
    protected $signature = 'permission:dev-update';
    protected $description = 'Perintah lama dinonaktifkan agar izin role tidak tertimpa';

    public function handle(): int
    {
        $this->error('Pemberian seluruh izin dihentikan. Gunakan pusdipres:akses untuk audit.');
        return self::FAILURE;
    }
}
