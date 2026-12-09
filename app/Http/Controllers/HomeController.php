<?php

namespace App\Http\Controllers;

use App\Awards;
use App\BoardDirector;
use App\Business;
use App\Careers;
use App\Clients;
use App\ExecutiveCommittee;
use App\Management;
use App\News;
use App\User;

class HomeController extends Controller
{
    public function index()
    {
        $clients = Clients::show()->take(8)->get();
        $careers = Careers::show()->get();
        return view('home', [
            'clients' => $clients,
            'careers' => $careers
        ]);
    }

    public function dashboard()
    {
        $inProgressCount = Business::where("status", "work_in_process")->count();
        $completeCount = Business::where("status", "complete")->count();
        return view('dashboard', [
            'activeTab' => 'overview',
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
            'activeTab' => 'businesses',
            'search' => null
        ]);
    }

    public function dashboardCareers()
    {
        $careers = Careers::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'careers' => $careers,
            'activeTab' => 'careers',
            'search' => null
        ]);
    }

    public function dashboardClients()
    {
        $clients = Clients::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'clients' => $clients,
            'activeTab' => 'clients',
            'search' => null
        ]);
    }

    public function dashboardAwards()
    {
        $awards = Awards::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'awards' => $awards,
            'activeTab' => 'awards',
            'search' => null
        ]);
    }

    public function dashboardManagements()
    {
        $managements = Management::orderBy('priority', 'asc')
            ->paginate(10);
        return view('dashboard', [
            'managements' => $managements,
            'activeTab' => 'managements',
            'search' => null
        ]);
    }

    public function dashboardBoardDirector()
    {
        $boardDirectors = BoardDirector::orderBy('priority', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('dashboard', [
            'boardDirectors' => $boardDirectors,
            'activeTab' => 'board-directors',
            'search' => null,
        ]);
    }

    public function dashboardExecutiveCommittee()
    {
        $executiveCommittees = ExecutiveCommittee::orderBy('priority', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('dashboard', [
            'executiveCommittees' => $executiveCommittees,
            'activeTab' => 'executive-committees',
            'search' => null,
        ]);
    }

    public function dashboardNews()
    {
        $news = News::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'news' => $news,
            'activeTab' => 'news',
            'search' => null
        ]);
    }

    public function dashboardUsers()
    {
        $users = User::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard', [
            'users' => $users,
            'activeTab' => 'users',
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

        $boardDirectors = BoardDirector::where('display', true)
            ->orderBy('priority', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $executiveCommittees = ExecutiveCommittee::where('display', true)
            ->orderBy('priority', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('about', [
            'clients' => $clients,
            'managements' => $managements,
            'boardDirectors' => $boardDirectors,
            'executiveCommittees' => $executiveCommittees,
        ]);
    }
}
