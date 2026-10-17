<?php

namespace App\Http\Controllers;

use App\Support\ContactMessages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class ContactMessageController extends Controller
{
    public function store(Request $request, ContactMessages $messages)
    {
        if (in_array($request->input('locale'), ['id', 'en'], true)) {
            app()->setLocale($request->input('locale'));
        }
        $data = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'message' => ['required', 'string', 'max:10000'],
            'submission_key' => ['required', 'uuid'],
            'source' => ['required', Rule::in(['home', 'contact'])],
            'locale' => ['required', Rule::in(['id', 'en'])],
            'website' => ['nullable', 'string', 'max:0'],
        ]);
        try {
            $messages->receive($data);
        } catch (\Symfony\Component\HttpKernel\Exception\ConflictHttpException $exception) {
            return response()->json(['message' => __('contact.conflict')], 409);
        } catch (Throwable $exception) {
            // DB exceptions may contain email/message bindings; never log their raw text.
            Log::error('Contact inbox persistence failed', ['exception_type' => get_class($exception)]);

            return response()->json(['message' => __('contact.failed')], 503)->header('Retry-After', '60');
        }
        if (! $request->expectsJson()) {
            return redirect()->route('filament.persUser.pages.contact-us')->with('contact_received', __('contact.received'));
        }

        return response()->json(['status' => 'received', 'message' => __('contact.received'), 'next_submission_key' => (string) \Illuminate\Support\Str::uuid()], 201);
    }
}
