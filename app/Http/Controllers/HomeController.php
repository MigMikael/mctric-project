<?php

namespace App\Http\Controllers;

use App\Business;
use App\Careers;
use App\Clients;
use App\Awards;
use App\Management;
use App\News;
use App\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $clients = Clients::show()->take(8)->get();
        $awards = Awards::show()->get();
        $careers = Careers::show()->get();
        return view('home', [
            'clients' => $clients,
            'awards' => $awards,
            'careers' => $careers
        ]);
    }

    public function dashboard()
    {
        $businesses = Business::paginate(10);
        $clients = Clients::paginate(10);
        $awards = Awards::paginate(10);
        $careers = Careers::paginate(10);
        $managements = Management::paginate(10);
        $news = News::paginate(10);
        $users = User::paginate(10);
        return view('dashboard', [
            'businesses' => $businesses,
            'clients' => $clients,
            'awards' => $awards,
            'careers' => $careers,
            'managements' => $managements,
            'news' => $news,
            'users' => $users,
        ]);
    }

    public function dashboardSummary()
    {
        $inProgressCount = Business::where("status", "work_in_process")->count();
        $completeCount = Business::where("status", "complete")->count();
        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => [],
            'careers' => [],
            'managements' => [],
            'news' => [],
            'users' => [],
            'activeTab' => 'summary',
            'inProgressCount' => $inProgressCount,
            'completeCount' => $completeCount,
            'search' => null
        ]);
    }

    public function dashboardBusinesses()
    {
        $businesses = Business::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => $businesses,
            'clients' => [],
            'awards' => [],
            'careers' => [],
            'managements' => [],
            'news' => [],
            'users' => [],
            'activeTab' => 'businesses',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function dashboardCareers()
    {
        $careers = Careers::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => [],
            'careers' => $careers,
            'managements' => [],
            'news' => [],
            'users' => [],
            'activeTab' => 'careers',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function dashboardClients()
    {
        $clients = Clients::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => [],
            'clients' => $clients,
            'awards' => [],
            'careers' => [],
            'managements' => [],
            'news' => [],
            'users' => [],
            'activeTab' => 'clients',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function dashboardAwards()
    {
        $awards = Awards::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => $awards,
            'careers' => [],
            'managements' => [],
            'news' => [],
            'users' => [],
            'activeTab' => 'awards',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function dashboardManagements()
    {
        $managements = Management::orderBy('priority', 'asc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => [],
            'careers' => [],
            'managements' => $managements,
            'news' => [],
            'users' => [],
            'activeTab' => 'managements',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function dashboardNews()
    {
        $news = News::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => [],
            'careers' => [],
            'managements' => [],
            'news' => $news,
            'users' => [],
            'activeTab' => 'news',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function dashboardUsers()
    {
        $users = User::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => [],
            'careers' => [],
            'managements' => [],
            'news' => [],
            'users' => $users,
            'activeTab' => 'users',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => null
        ]);
    }

    public function about()
    {
        $clients = Clients::show()->take(8)->get();

        $managements = Management::where('display', true)
            ->orderBy('priority', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('about', [
            'clients' => $clients,
            'managements' => $managements,
        ]);
    }
}
