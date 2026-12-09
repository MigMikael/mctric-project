<?php

namespace App\Http\Controllers;

use App\Careers;
use Illuminate\Http\Request;
use App\Traits\ImageTrait;

class CareersController extends Controller
{
    use ImageTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $careers = Careers::where('display', true)
                ->orderBy('created_at', 'desc')
                ->get();
        return response(view('career.index', [
            'careers' => $careers
        ]));
    }

    public function search(Request $request)
    {
        $query = $request->query('query');
        $careers = Careers::where("name", "like", "%".$query."%")
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->appends(['query' => $query]);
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
            'search' => $query
        ]);
    }

    public function attemptSearch(Request $request)
    {
        $request = $request->all();
        $query = $request['query'];

        return redirect("/careers/search?query=".$query);
    }

    public function sort()
    {
        $careers = Careers::orderBy('priority', 'desc')->get();
        return response(view('career.sort', [
            'careers' => $careers
        ]));
    }

    public function storeSort(Request $request)
    {
        $request = $request->all();
        $sortedCareers = $request['sorted'];

        $idString = str_replace('order[]=', '', $sortedCareers);
        $idString = str_replace('&', ' ', $idString);
        $idArr = explode(' ', $idString);

        //$total = Careers::all()->count();

        $total = Careers::count();

        foreach ($idArr as $id) {
            $business = Careers::find($id);
            $business->priority = $total;
            $business->save();
            $total--;
        }

        return redirect()->action("HomeController@dashboardCareers");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response(view('career.create'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $career = $request->all();
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $image = $this->storeImage($file, "");
            $career['image_id'] = $image->id;
        }

        //$total = Careers::all()->count();

        $total = Careers::count();

        $career['priority'] = $total + 1;

        Careers::create($career);
        return redirect()->action("HomeController@dashboardCareers");
    }

    /**
     * Display the specified resource.
     *
     * @param $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show($id)
    {
        $career = Careers::findOrFail($id);
        return view('career.show', ['career' => $career]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $career = Careers::findOrFail($id);

        return view('career.edit', [
            'career' => $career
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $career = Careers::findOrFail($id);
        $updateCareer = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $image = $this->storeImage($file, '');
            $updateCareer['image_id'] = $image->id;
        }

        $career->update($updateCareer);
        return redirect()->action("HomeController@dashboardCareers");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $career = Careers::findOrFail($id);
        $career->delete();

        return redirect()->action("HomeController@dashboardCareers");
    }
}
