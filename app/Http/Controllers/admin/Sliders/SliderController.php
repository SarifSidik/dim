<?php

namespace App\Http\Controllers\admin\Sliders;

use Illuminate\Http\Request;
use App\Models\Sliders\Slider;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Sliders\SlidersRequest;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sliders = Slider::all();
        return view('admin.pages.sliders.index')->with(['sliders' => $sliders]);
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
    public function store(SlidersRequest $request)
    {
        // dd($request->all());
        $imageName = request()->file('image')->store("slider");

        $data = array(
            'title' => $request->title,
            'description' => $request->description,
            'image' =>  $imageName
        );

        Slider::create($data);
        return redirect()->route('sliders.index');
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
        $sliders = Slider::findOrFail($id);
        return view('admin.pages.sliders.edit')->with(['sliders' => $sliders]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $sliders =  Slider::findOrFail($id);
        if (request()->file('image')) {
            Storage::delete($sliders->image);
            $imageName = request()->file('image')->store("slider");
        }

        $sliders->title = $request->title;
        $sliders->description = $request->description;
        $sliders->image = $imageName;
        $sliders->save();

        return redirect()->route('sliders.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sliders = Slider::findOrFail($id);
        $sliders->delete();
        Storage::delete($sliders->image);
        return redirect()->route('sliders.index');
    }
}
