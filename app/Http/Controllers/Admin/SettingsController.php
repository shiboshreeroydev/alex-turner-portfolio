<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'settings' => Setting::orderBy('sort_order')->get()->groupBy('group'),
        ]);
    }
    public function update(Request $request)
    {
        $request->validate(['settings' => ['required', 'array'], 'settings.*' => ['nullable', 'string', 'max:5000']]);
        foreach ($request->input('settings', []) as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }
        return redirect()->route('admin.settings')->with('toast', 'Site settings saved. The homepage is updated.');
    }
}
