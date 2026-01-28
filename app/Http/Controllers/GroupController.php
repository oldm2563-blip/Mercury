<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function edit_group_form(Group $group){
        return view('edit_group', ['group' => $group]);
    }

    public function create(Request $request) {
        $inputedFields = $request->validate([
            'name' => ['required', 'min:4'],
            'description' => 'required'
        ]);
        $inputedFields['name'] = strip_tags($inputedFields['name']);
        $inputedFields['description'] = strip_tags($inputedFields['description']);
        Group::create($inputedFields);
        return redirect('/groups')->with('success', 'Group was successfully created');
    }

    public function assign_form(){
        $contacts = Contact::whereNull('group_id')->get();
        $groups = Group::all();
        return view('assign', ['contacts' => $contacts, 'groups' => $groups]);
    }
    
    public function delete(Group $group){
        $group->delete();
        return redirect('/groups')->with('success', 'Group was successfully deleted');
    }
    

    public function edit(Group $group, Request $request){
        $formFields = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $group->update($formFields);
        return redirect('/groups')->with('success', 'Contact Was Edited Successfully');
    }
}