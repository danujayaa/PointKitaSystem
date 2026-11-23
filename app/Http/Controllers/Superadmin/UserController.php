<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Core\User;
use App\Services\Superadmin\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index(Request $request)
    {
        $data = $this->userService->index($request);

        return view(
            'superadmin.user.index',
            $data
        );
    }

    public function searchStores(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $stores = $this->userService->searchStores(
            $request->input('q', '')
        );

        return response()->json([
            'success' => true,
            'data' => $stores,
        ]);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()
                ->with(
                    'error',
                    'Anda tidak dapat menonaktifkan akun sendiri.'
                );
        }

        $result = $this->userService->deactivate($user);

        return back()->with(
            $result['updated']
                ? 'success'
                : 'info',
            $result['message']
        );
    }
    public function activate(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()
                ->with(
                    'error',
                    'Anda tidak dapat mengaktifkan akun sendiri.'
                );
        }

        $result = $this->userService->activate($user);

        return back()->with(
            $result['updated']
                ? 'success'
                : 'info',
            $result['message']
        );
    }
}
