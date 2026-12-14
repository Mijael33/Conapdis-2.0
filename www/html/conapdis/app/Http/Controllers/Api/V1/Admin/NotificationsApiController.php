<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NotificationsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$busine_id = (auth()->user()->busine) ? auth()->user()->busine[0]->id : null;

         $notifications = auth()->user()
                                        ->unreadNotifications
                                        ->addModels()
                                        ->map(function($noty) {
                                                    
                                            return[
                                                'id_notification'  => $noty->id,
                                                'title'            => $noty->data['title'],
                                                'description'      => $noty->data['description'],
                                                'type'             => $noty->data['type'],
                                                'model_name'       => $noty->data['model_name'],
                                                'model'            => $noty->data['model'],
                                            ];
                                        });
        
        return response()->json([
            'errors'    => false,
            'success'   => true,
            'message'   => 'notifications',
            'data'      => $notifications
        ], 200);

        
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\yes  $yes
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\yes  $yes
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\yes  $yes
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\yes  $yes
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //
    }

    public function markNotification(Request $request, $id=null)
    {
        $data = auth()->user()
                    ->unreadNotifications
                    ->filter(function($noty) use($id){
                        return ($id == $noty->id);
                    
                    })->markAsRead();

            return response()->json([
                'errors'    => false,
                'success'   => true,
                'message'   => 'mark_notification',
                'data'      => $data
            ], 200);
    }
}
