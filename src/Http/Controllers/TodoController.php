<?php

declare(strict_types=1);

namespace Herkobi\Todo\Http\Controllers;

use App\Http\Controllers\Controller;
use Herkobi\Todo\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class TodoController extends Controller
{
    public function index(): Response
    {
        // Publish edilen sayfa host'un pages/** tarama yoluna düştüğü için
        // 'panel/todo/index' ekstra yapılandırma olmadan çözülür.
        return Inertia::render('panel/todo/index', [
            'todos' => Todo::query()->latest()->get(['id', 'title', 'done']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Todo::query()->create($data);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Görev eklendi.',
        ]);
    }
}
