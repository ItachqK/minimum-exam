<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Status;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $statusKey = config('site.status.key', 'id');
        $statusFk = config('site.application.status_fk');
        $counts = ['all' => Application::count()];

        foreach (Status::orderBy($statusKey)->get() as $s) {
            $counts[$s->getKey()] = Application::where($statusFk, $s->getKey())->count();
        }

        return view('admin.dashboard', [
            'counts' => $counts,
            'statuses' => Status::orderBy($statusKey)->get(),
            'latest' => Application::with(['user', 'catalog', 'status'])
                ->orderByDesc(config('site.application.key', 'id'))->limit(5)->get(),
        ]);
    }

    public function applications(Request $request)
    {
        $statusFk = config('site.application.status_fk');
        $query = Application::with(['user', 'catalog', 'status']);

        if ($request->filled('status')) {
            $query->where($statusFk, $request->integer('status'));
        }

        $keys = ['id' => config('site.application.key', 'id'),
                 'date' => config('site.application.date'),
                 'status' => $statusFk];
        $sort = array_key_exists((string) $request->query('sort'), $keys) ? $request->query('sort') : 'id';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';
        $query->reorder($keys[$sort], $dir);

        if ($request->filled('q')) {
            $q = trim((string) $request->query('q'));
            $name = config('site.user.name');
            $login = config('site.user.login');
            $query->whereHas('user', fn ($sub) => $sub->where($name, 'like', "%$q%")->orWhere($login, 'like', "%$q%"));
        }

        return view('admin.applications', [
            'items' => $query->paginate(10)->withQueryString(),
            'statuses' => Status::orderBy(config('site.status.key', 'id'))->get(),
            'status' => $request->query('status'),
            'search' => $request->query('q'),
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate(['status' => ['required', 'integer']]);

        $next = $application->nextStatus();
        if ($next === null || (int) $next->getKey() !== (int) $request->integer('status')) {
            return back()->withErrors(['status' => 'Статус меняется только вперёд.']);
        }

        $application->{config('site.application.status_fk')} = $next->getKey();
        $application->save();

        return back()->with('success', 'Статус обновлён.');
    }
}
