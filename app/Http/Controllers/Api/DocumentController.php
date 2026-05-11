<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\S3FileService;
use App\Traits\HttpResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    use HttpResponseTrait;

    public function __construct(protected S3FileService $fileService)
    {
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png|max:10240',
            'directory' => 'nullable|string',
        ]);

        try {
            $directory = 'documents/' . ($request->input('directory') ?? 'uploads');
            $path = $this->fileService->uploadFile($request->file('file'), $directory, 'private');

            return $this->success(
                ['path' => $path, 'url' => $this->fileService->getUrl($path)],
                'Document uploaded successfully'
            );
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 400);
        }
    }

    public function download(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            if (!$this->fileService->exists($request->input('path'))) {
                return $this->error([], 'Document not found', 404);
            }

            $url = $this->fileService->temporaryUrl(
                $request->input('path'),
                now()->addMinutes(30)
            );

            return $this->success(['url' => $url], 'Download URL generated');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 400);
        }
    }

    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            if (!$this->fileService->exists($request->input('path'))) {
                return $this->error([], 'Document not found', 404);
            }

            $this->fileService->delete($request->input('path'));

            return $this->success([], 'Document deleted successfully');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 400);
        }
    }

    public function list(Request $request): JsonResponse
    {
        $request->validate([
            'directory' => 'nullable|string',
            'recursive' => 'nullable|boolean',
        ]);

        try {
            $directory = $request->input('directory') ?? 'documents';
            $recursive = $request->boolean('recursive', false);

            $files = $this->fileService->listFiles($directory, $recursive);

            return $this->success(['files' => $files], 'Documents retrieved successfully');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 400);
        }
    }

    public function exists(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            $exists = $this->fileService->exists($request->input('path'));

            return $this->success(['exists' => $exists], 'Document checked successfully');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 400);
        }
    }
}
