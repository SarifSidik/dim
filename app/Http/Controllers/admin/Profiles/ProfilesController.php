<?php

namespace App\Http\Controllers\admin\Profiles;

use Illuminate\Http\Request;
use App\Models\Profiles\Profile;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Profiles\ProfilesRequest;

class ProfilesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profiles = Profile::all();
        return view('admin.pages.profiles.index')->with(['profiles' => $profiles]);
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
    public function store(ProfilesRequest $request)
    {
        $legality = request()->file('legality')->store("profiles");
        $strukture = request()->file('strukture')->store("profiles");


        $data = array(
            'visi' => $request->visi,
            'misi' => $request->misi,
            'moto' => $request->moto,
            'description' => $request->description,
            'legality' =>  $legality,
            'strukture' => $strukture
        );

        Profile::create($data);
        return redirect()->route('profiles.index');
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
        $profiles = Profile::findOrFail($id);
        return view('admin.pages.profiles.edit')->with(['profiles' => $profiles]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProfilesRequest $request, $id)
    {
        $profiles =  Profile::findOrFail($id);
        if (request()->file('legality')) {
            Storage::delete($profiles->legality);
            $legality = request()->file('legality')->store("profiles");

            Storage::delete($profiles->strukture);
            $strukture = request()->file('strukture')->store("profiles");
        }

        $profiles->visi = $request->visi;
        $profiles->misi = $request->misi;
        $profiles->moto = $request->moto;
        $profiles->description = $request->description;
        $profiles->legality = $legality;
        $profiles->strukture = $strukture;
        $profiles->save();

        return redirect()->route('profiles.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $profiles = Profile::findOrFail($id);
        $profiles->delete();
        Storage::delete($profiles->legality);
        Storage::delete($profiles->strukture);
        return redirect()->route('profiles.index');
    }
}
