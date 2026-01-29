<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function view_group($groupid)
    {
        $group = Group::findOrFail($groupid);
        $contacts = Contact::where('group_id', $groupid)->with('group')->get();
        return view('group', compact('group', 'contacts'));
    }

    public function create(Request $request)
    {
        $formFields = $request->validate([
            'full_name' => 'required',
            'email' => ['required', 'email','unique:contacts,email'],
            'number' => 'required',
        ]);

        Contact::create($formFields);
        return redirect()->back()->with('success', 'Contact Created Successfully');
    }

    public function assign(Request $request)
    {
        $formFields = $request->validate([
            'contact_id' => ['required', 'exists:contacts,id'],
            'group_id' => ['required', 'exists:groups,id']
        ]);
        $contact = Contact::find($formFields['contact_id']);
        $contact->group_id = $formFields['group_id'];
        $contact->save();
        return redirect()->back()->with('success', 'contact assigned to a Group');
    }

    public function edit_form(Contact $contact){
        return view('edit_contact', ['contact' => $contact]);
    }


    public function edit(Contact $contact, Request $request){
        $formFields = $request->validate([
            'full_name' => 'required',
            'email' => ['required', 'email'],
            'number' => 'required',
        ]);
        $contact->update($formFields);
        return redirect('/')->with('success', 'Contact Was Edited Successfully');
    }

    public function delete(Contact $contact){
        $contact->delete();
        return redirect('/')->with('success', 'Contact was successfully Deleted');
    }

    public function search(Request $request){
        $contacts = Contact::where('full_name', 'like', '%' . $request->search . '%')->get();
        return view('filteredcontacts' , ['contacts' => $contacts]);
    }
}
