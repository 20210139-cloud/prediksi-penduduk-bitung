<?php

namespace App\Providers\Traits;

trait HasRoles{
    
    public function roles(): bool
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
    public function isUser(): bool
    {
        return $this->hasRole('user');
    }
    
    /**
        
    */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}