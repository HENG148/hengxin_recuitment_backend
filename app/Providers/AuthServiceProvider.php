<?php

namespace App\Providers;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider 
{
  protected $policies = [/* Model => Policy */];
  public function boot(): void{$this->registerPolicies();}
}

?>