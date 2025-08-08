<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Prism\Prism\Prism;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Prism\Prism\Facades\Tool;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Prism\Prism\ValueObjects\Media\Image;
use Prism\Prism\ValueObjects\Media\Document;
use Prism\Prism\ValueObjects\Messages\UserMessage;


class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required_without:files|string|max:2000',
            'files' => 'sometimes|array|max:5',
            'files.*' => 'file|max:10240|mimes:txt,pdf,doc,docx,jpg,jpeg,png,gif,csv,json,xml',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $userMessage = $request->input('message');
            $uploadedFiles = [];
            $documents = [];

            // Handle file uploads
            if ($request->hasFile('files')) {
                // Ensure the storage directory exists
                if (!Storage::disk('public')->exists('chat-uploads')) {
                    Storage::disk('public')->makeDirectory('chat-uploads');
                }

                foreach ($request->file('files') as $file) {
                    $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('chat-uploads', $fileName, 'public');
                    $fullPath = storage_path('app/public/' . $filePath);
                    
                    $uploadedFiles[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $filePath,
                        'size' => $file->getSize(),
                        'type' => $file->getMimeType(),
                        'full_path' => $fullPath,
                    ];

                    // Add document for AI processing if it's a supported type
                    // OpenAI GPT-4o primarily supports PDF files for document analysis
                    if (in_array($file->getClientOriginalExtension(), ['pdf'])) {
                        $documents[] = Document::fromLocalPath($fullPath);
                    }
                }
            }

            $searchTool = Tool::as('search')
    ->for('Search for current information')
    ->withStringParameter('query', 'The search query')
    ->using(function (string $query): string {
        // Your search implementation
        return "Search results for: {$query}";
    });

            // Prepare prompt for AI
            $prompt = "You are a helpful AI assistant for a company called Hizo. An admin has sent you a message: " . $userMessage;
            
            if (!empty($uploadedFiles)) {
                $pdfFiles = array_filter($uploadedFiles, fn($file) => pathinfo($file['name'], PATHINFO_EXTENSION) === 'csv');
                $otherFiles = array_filter($uploadedFiles, fn($file) => pathinfo($file['name'], PATHINFO_EXTENSION) !== 'csv');
                
                if (!empty($pdfFiles)) {
                    $prompt .= "\n\nThe admin (accountant) has uploaded " . count($pdfFiles) . " CSV file(s): " . 
                        implode(', ', array_column($pdfFiles, 'name')) . 
                        ". Please analyze the content of these files and provide the following insights:\n" .
                        "- Total credit amount (in Naira)\n" .
                        "- Total debit amount (in Naira)\n" .
                        "- The most frequently used beneficiary bank\n" .
                        "- The date with the highest number of transactions\n" .
                        "- The most frequently used beneficiary account number";
                }
                
                if (!empty($otherFiles)) {
                    $prompt .= "\n\nThe user has also uploaded " . count($otherFiles) . " other file(s): " . 
                        implode(', ', array_column($otherFiles, 'name')) . 
                        ". While I cannot directly analyze these files (only PDF files are supported for content analysis), I acknowledge their upload and can discuss them based on their filenames and your description.";
                }
            }

            // Generate AI response using Prism
            if (!empty($documents)) {
                // Use messages when documents are present
                $response = Prism::text()
                    ->using('openai', 'gpt-4o')
                    ->withMessages([
                        new UserMessage($prompt, $documents)
                    ])
                    ->withTools([$searchTool])
                    ->asText();
            } else {
                // Use simple prompt when no documents
                $response = Prism::text()
                    ->using('openai', 'gpt-4o')
                    ->withPrompt($prompt)
                    ->asText();
            }

            return response()->json([
                'success' => true,
                'response' => $response->text ?? 'I received your message and files successfully!',
                'files' => array_map(function($file) {
                    return [
                        'name' => $file['name'],
                        'size' => $this->formatFileSize($file['size'])
                    ];
                }, $uploadedFiles),
                'timestamp' => now()->toISOString(),
            ]);

        } catch (\Exception $e) {
            Log::error('Chat controller error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to process your request: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadFile(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filePath = $request->query('path');
        
        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download(storage_path('app/public/' . $filePath));
    }

    private function formatFileSize(int $size): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }
        
        return round($size, 2) . ' ' . $units[$unitIndex];
    }
}
