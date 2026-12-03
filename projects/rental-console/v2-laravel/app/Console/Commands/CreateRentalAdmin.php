<?php
// Create the first administrator without exposing a plaintext password in SQL.
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class CreateRentalAdmin extends Command
{
    protected $signature='rental:create-admin {name} {username} {--email=}';
    protected $description='Create an administrator account for Rental Console';
    public function handle():int{
        $password=$this->secret('Password (minimum 12 characters)');
        if(strlen($password)<12){$this->error('Password harus minimal 12 karakter.');return self::FAILURE;}
        $roleId=DB::table('roles')->where('role_key','admin')->value('id');
        if(!$roleId){$this->error('Role admin tidak ditemukan. Import database/schema.sql dahulu.');return self::FAILURE;}
        User::create(['full_name'=>$this->argument('name'),'username'=>$this->argument('username'),'email'=>$this->option('email'),'role_id'=>$roleId,'password_hash'=>Hash::make($password),'is_active'=>1]);
        $this->info('Admin berhasil dibuat: '.$this->argument('username'));return self::SUCCESS;
    }
}