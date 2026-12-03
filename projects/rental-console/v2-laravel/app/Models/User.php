<?php
// Existing Rental Console users use password_hash and role_id columns.
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{
    protected $table='users';
    protected $fillable=['role_id','full_name','username','email','password_hash','is_active'];
    protected $hidden=['password_hash'];
    public function getAuthPassword(){ return $this->password_hash; }
    public function getNameAttribute(){ return $this->full_name; }
    public function role(){ return $this->belongsTo(Role::class); }
}