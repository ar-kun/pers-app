<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

final class ContactMessages
{
    public function receive(array $data): ContactMessage
    {
        $data = Arr::only($data, ['email', 'message', 'submission_key', 'source', 'locale']);
        $data['submission_key'] = strtolower($data['submission_key']);
        $data['email'] = mb_strtolower(trim($data['email']));
        $data['message'] = trim($data['message']);
        $hash = hash('sha256', json_encode(['email' => $data['email'], 'message' => $data['message'], 'source' => $data['source'], 'locale' => $data['locale']], JSON_THROW_ON_ERROR));
        $existing = ContactMessage::where('submission_key', $data['submission_key'])->first();
        if ($existing) {
            return $this->replay($existing, $hash);
        }
        try {
            return DB::transaction(fn () => ContactMessage::create([...$data, 'submission_hash' => $hash, 'status' => 'unread']));
        } catch (UniqueConstraintViolationException $exception) {
            $existing = ContactMessage::where('submission_key', $data['submission_key'])->first();
            if (! $existing) {
                throw $exception;
            }

            return $this->replay($existing, $hash);
        }
    }

    private function replay(ContactMessage $existing, string $hash): ContactMessage
    {
        if (! hash_equals($existing->submission_hash, $hash)) {
            throw new ConflictHttpException('Submission key already used for another message.');
        }

        return $existing;
    }

    public function setStatus(User $actor, ContactMessage $message, string $status): void
    {
        Validator::make(['status' => $status], ['status' => ['required', Rule::in(ContactMessage::STATUSES)]])->validate();
        DB::transaction(function () use ($actor, $message, $status): void {
            $actor = User::findOrFail($actor->id);
            abort_unless($actor->hasVerifiedEmail(), 403);
            $current = ContactMessage::whereKey($message->id)->lockForUpdate()->firstOrFail();
            Gate::forUser($actor)->authorize('update', $current);
            if ($current->status !== $status) {
                $current->update(['status' => $status, 'processed_by' => $actor->id]);
            }
        }, 3);
    }
}
