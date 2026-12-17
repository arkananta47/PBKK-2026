<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login')
                ->with('error', 'Please login first.');
        }

        $allowedRoles = $arguments ?? ['admin'];

        if (!in_array(session()->get('user_role'), $allowedRoles, true)) {
            return redirect()->to('/')
                ->with('error', 'You do not have permission to access this page.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No additional action required.
    }
}
