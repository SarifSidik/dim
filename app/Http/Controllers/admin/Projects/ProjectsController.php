<?php

namespace App\Http\Controllers\admin\Projects;

use Illuminate\Http\Request;
use App\Models\Projects\Project;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Projects\ProjectsRequest;
use App\Models\Categories\Category;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // dd();
        $projects = Project::all();
        $categories = Category::all();
        return view('admin.pages.projects.index')->with(['projects' => $projects, 'categories' => $categories]);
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
    public function store(ProjectsRequest $request)
    {
        // dd($request->all());
        if ($request->file('image')) {

            foreach ($request->file('image') as $image) {
                $imageName[] = $image->store("projects");
            }
        }

        $data = array(
            'title' => $request->title,
            'description' => $request->description,
            'client' => $request->client,
            'image' =>  json_encode($imageName),
            'category_id' => $request->categories
        );

        Project::create($data);
        return redirect()->route('projects.index');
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
        $projects = Project::findOrFail($id);
        $categories = Category::all();
        return view('admin.pages.projects.edit')->with(['projects' => $projects, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProjectsRequest $request, $id)
    {
        // dd($request->all());
        $projects =  Project::findOrFail($id);

        if ($projects->image) {

            foreach (json_decode($projects->image) as $delItems) {
                Storage::delete($delItems);
            }

            foreach ($request->file('image') as $image) {
                $arrImage[] = $image->store("projects");
            }
        }


        $projects->image = json_encode($arrImage);
        $projects->title = $request->title;
        $projects->description = $request->description;
        $projects->client = $request->client;
        $projects->category_id = $request->categories;
        $projects->save();

        return redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $projects = Project::findOrFail($id);
        $projects->delete();
        foreach (json_decode($projects->image) as $delItems) {
            Storage::delete($delItems);
        }
        return redirect()->route('projects.index');
    }
}
