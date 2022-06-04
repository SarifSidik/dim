<?php

namespace App\Http\Controllers\admin\Performances;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Performances\Performance;
use App\Http\Requests\Performances\PerformancesRequest;

class PerformancesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $performances = Performance::all();
        return view('admin.pages.performances.index')->with(['performances' => $performances]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PerformancesRequest $request)
    {
        $image = request()->file('image')->store("performances");


        $data = array(
            'title' => $request->title,
            'list' => $request->list,
            'description' => $request->description,
            'image' =>  $image
        );

        Performance::create($data);
        return redirect()->route('performances.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $performances = Performance::findOrFail($id);
        return view('admin.pages.performances.edit')->with(['performances' => $performances]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PerformancesRequest $request, $id)
    {
        $performances =  Performance::findOrFail($id);
        if (request()->file('image')) {
            Storage::delete($performances->image);
            $image = request()->file('image')->store("performances");
        }

        $performances->title = $request->title;
        $performances->list = $request->list;
        $performances->description = $request->description;
        $performances->image = $image;
        $performances->save();

        return redirect()->route('performances.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $performances = Performance::findOrFail($id);
        $performances->delete();
        Storage::delete($performances->image);
        return redirect()->route('performances.index');
    }
}
