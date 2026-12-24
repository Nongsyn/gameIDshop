<?php

class AdminMiddleware
{
    public function handle(): array
    {
        return Security::requireRole('admin');
    }
}