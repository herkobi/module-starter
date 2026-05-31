<?php

declare(strict_types=1);

namespace Herkobi\Todo;

use App\Support\Registry\MenuRegistry;
use App\Support\Registry\PermissionRegistry;
use Herkobi\Todo\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Modülün katkı noktası. Tüm hook bağlamaları register() içinde yapılır;
 * böylece çekirdek (rota yüklemesi gibi) tetiklemeden önce hazırdırlar.
 */
final class TodoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // (a) Rotalar — panel middleware grubunun İÇİNDE tetiklenir.
        //     ->name('todos.index') => panel.todos.index, URL => /panel/todos
        hooks()->action('panel.routes.register', function (): void {
            Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
            Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
        });

        // (b) Menü — kullanıcı bazında, yetki-filtreli kurulur.
        hooks()->action('panel.menu.register', function (MenuRegistry $menu): void {
            $menu->add('panel', 'platform', [
                'key' => 'panel.todos',
                'title' => 'Görevler',
                'href' => route('panel.todos.index'),
                'icon' => 'bookMarked', // host'taki resources/js/lib/navigation-icons.ts anahtarı
                'permission' => 'panel.todos.index',
                'order' => 50,
            ]);
        });

        // (c) Yetkiler — source = modül anahtarı (install/uninstall bunu kullanır).
        hooks()->action('panel.permissions.register', function (PermissionRegistry $permissions): void {
            $permissions->addMany('panel', [
                ['name' => 'panel.todos.index', 'group' => 'Görevler', 'label' => 'Görevleri görüntüle'],
                ['name' => 'panel.todos.store', 'group' => 'Görevler', 'label' => 'Görev ekle'],
            ], source: 'todo');
        });
    }

    public function boot(): void
    {
        // Migration'lar pakette kalır, modülle versiyonlanır.
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
