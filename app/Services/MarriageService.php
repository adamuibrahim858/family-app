<?php

namespace App\Services;

use App\Models\Marriage;
use App\Models\Husband;
use App\Models\Wife;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class MarriageService
{
    public function __construct(protected AuditService $auditService) {}

    public function getFilteredMarriages(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Marriage::with(['husband.person', 'wife.person', 'children.person']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('husband.person', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            })->orWhereHas('wife.person', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['marriage_type'])) {
            $query->where('marriage_type', $filters['marriage_type']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function createMarriage(array $data, ?UploadedFile $certificate = null): Marriage
    {
        if ($certificate) {
            $path = $certificate->store('certificates', 'public');
            $data['marriage_certificate'] = Storage::url($path);
        }

        $data['created_by'] = Auth::id();

        $marriage = Marriage::create($data);

        $this->auditService->logActivity('Created Marriage', $marriage, $data);
        $this->auditService->logAudit($marriage, 'created', null, $marriage->toArray());

        return $marriage;
    }

    public function updateMarriage(Marriage $marriage, array $data, ?UploadedFile $certificate = null): Marriage
    {
        $oldValues = $marriage->toArray();

        if ($certificate) {
            if ($marriage->marriage_certificate && Storage::disk('public')->exists(str_replace('/storage/', '', $marriage->marriage_certificate))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $marriage->marriage_certificate));
            }
            $path = $certificate->store('certificates', 'public');
            $data['marriage_certificate'] = Storage::url($path);
        }

        $marriage->update($data);

        $this->auditService->logActivity('Updated Marriage', $marriage, $data);
        $this->auditService->logAudit($marriage, 'updated', $oldValues, $marriage->toArray());

        return $marriage;
    }

    public function deleteMarriage(Marriage $marriage): bool
    {
        $oldValues = $marriage->toArray();
        $deleted = $marriage->delete();

        $this->auditService->logActivity('Deleted Marriage', $marriage);
        $this->auditService->logAudit($marriage, 'deleted', $oldValues, null);

        return $deleted;
    }
}
