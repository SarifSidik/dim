<?php

namespace App\Http\Controllers\admin\Clients;

use Illuminate\Http\Request;
use App\Models\Clients\Client;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Clients\ClientsRequest;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $clients = Client::all();
        return view('admin.pages.clients.index')->with(['clients' => $clients]);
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
    public function store(ClientsRequest $request)
    {
        $imageName = request()->file('image')->store("clients");

        $data = array(
            'image' =>  $imageName,
            'name' => $request->name,
            'said' => $request->said,
            'company' => $request->company
        );

        Client::create($data);
        return redirect()->route('clients.index');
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
        $clients = Client::findOrFail($id);
        return view('admin.pages.clients.edit')->with(['clients' => $clients]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ClientsRequest $request, $id)
    {
        $clients =  Client::findOrFail($id);
        if (request()->file('image')) {
            Storage::delete($clients->image);
            $imageName = request()->file('image')->store("clients");
        }


        $clients->image = $imageName;
        $clients->name = $request->name;
        $clients->said = $request->said;
        $clients->company = $request->company;
        $clients->save();

        return redirect()->route('clients.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $clients = Client::findOrFail($id);
        $clients->delete();
        Storage::delete($clients->image);
        return redirect()->route('clients.index');
    }
}
