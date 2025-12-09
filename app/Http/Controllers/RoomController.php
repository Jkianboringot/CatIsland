<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return view('rooms.index');
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function show(Room $room)
    {
        $room->load('students');
        return view('rooms.show', compact('room'));
    }
}