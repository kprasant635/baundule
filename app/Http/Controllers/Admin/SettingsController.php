<?php

namespace App\Http\Controllers\Admin;

use App\Admin\FormHandler;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Settings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(Request $request)
    {
        $groups = config('site.groups');
        $tab = $request->query('tab', array_key_first($groups));
        abort_unless(isset($groups[$tab]), 404);

        $values = Setting::pluck('value', 'key')->all() + config('site.defaults');

        return view('admin.settings', compact('groups', 'tab', 'values'));
    }

    public function update(Request $request)
    {
        $groups = config('site.groups');
        $tab = $request->input('tab');
        abort_unless(isset($groups[$tab]), 404);
        $fields = $groups[$tab];

        $request->validate(FormHandler::uploadRules($fields));

        // Use a stand-in object so image fields can see (and replace) the current value.
        $current = new class extends Model {};
        foreach ($fields as $f) {
            $current->setAttribute($f['name'], setting($f['name']));
        }

        [$data] = FormHandler::extract($fields, $request, $current, 'settings');

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]);
        }
        Settings::flush();

        return redirect()->route('admin.settings', ['tab' => $tab])->with('success', 'Settings saved.');
    }
}
