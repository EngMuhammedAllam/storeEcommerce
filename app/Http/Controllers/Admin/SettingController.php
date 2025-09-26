<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Traits\ImagesTrait;
use Image ;

class SettingController extends Controller
{

    use ImagesTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.settings.index');

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SettingRequest $request, Setting $setting)
    {
        $model = Setting::findOrFail($setting->id);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->saveImage($request->logo, 'images/settings');
        }
        if ($request->has('favicon')) {
            $data['favicon'] = $this->saveImage($request->favicon, 'images/settings');
        }
        
        $model->update($data);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
