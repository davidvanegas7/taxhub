<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model {
    protected $fillable = ['name','nit','email'];
    public function users(){ return $this->hasMany(User::class); }
    public function invoices(){ return $this->hasMany(Invoice::class); }
    public function expenses(){ return $this->hasMany(Expense::class); }
    public function payrolls(){ return $this->hasMany(Payroll::class); }
}