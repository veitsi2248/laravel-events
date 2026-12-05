<?php

namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(){
        $events=Event::orderByDesc('id')->get();
        return view('events.index',compact('events'));
    }
    public function create(){
        return view('events.create');
    }
    public function store(Request $request){
        $validated=$request->validate([
            'title'=>'required|string|max:120',
            'place'=>'required|string|max:120',
        ]);
        Event::create($validated);
        return redirect()
        ->route('events.index')
        ->with('success','Мероприятие добавлено');
    }
    public function show(Event $event){
        return view('events.show',compact('event'));
    }
}
