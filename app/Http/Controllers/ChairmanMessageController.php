<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChairmanMessage;
use Illuminate\Support\Facades\File;


class ChairmanMessageController extends Controller
{
    //
    public function index()
    {
        $chairmanMessage = ChairmanMessage::first();
        return view('admin.chairman_message.index', compact('chairmanMessage'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $chairmanMessage = ChairmanMessage::first(); // Assuming only one message exists.

        if ($chairmanMessage) {
            $chairmanMessage->title = $request->title;
            $chairmanMessage->designation = $request->designation;
            $chairmanMessage->description = $request->description;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $folderPath = public_path('uploads/chairman_message');

                if (!File::exists($folderPath)) {
                    File::makeDirectory($folderPath, 0777, true);
                }
                $image->move($folderPath, $imageName);
                $chairmanMessage->image_path = $imageName;
            }


            $chairmanMessage->save();
            
            // Store translations for Bengali (bn) in translations table
            if ($request->has('title_bn')) {
                storeTranslation('chairman_messages', 'title', $chairmanMessage->id, 'bn', $request->title_bn);
            }
            
            if ($request->has('designation_bn')) {
                storeTranslation('chairman_messages', 'designation', $chairmanMessage->id, 'bn', $request->designation_bn);
            }
        
            if ($request->has('description_bn')) {
                storeTranslation('chairman_messages', 'description', $chairmanMessage->id, 'bn', $request->description_bn);
            }
    
        
            // Only update translation for English if necessary (to avoid overwriting existing content)
            if ($request->has('title')) {
                storeTranslation('chairman_messages', 'title', $chairmanMessage->id, 'en', $request->title);
            }
            
            if ($request->has('designation')) {
                storeTranslation('chairman_messages', 'designation', $chairmanMessage->id, 'en', $request->designation);
            }
        
            if ($request->has('description')) {
                storeTranslation('chairman_messages', 'description', $chairmanMessage->id, 'en', $request->description);
            }

            return redirect()->route('admin.chairman_message.index')->with('success', 'Chairman Message updated successfully!');
        }

        return redirect()->route('admin.chairman_message.index')->with('error', 'Chairman Message not found!');
    }
}
