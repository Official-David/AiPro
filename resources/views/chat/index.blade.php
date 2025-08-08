<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hizo AI Assistant - Your African Payment Helper</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/marked@9.1.6/marked.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <style>
        .chat-container {
            background: linear-gradient(135deg, #8B5FBF 0%, #6366F1 50%, #3B82F6 100%);
        }
        .message-bubble {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .typing-indicator {
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        .file-upload-zone {
            transition: all 0.3s ease;
        }
        
        /* Custom markdown styles */
        .prose code {
            background-color: #f3f4f6;
            padding: 0.125rem 0.25rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
        }
        .prose pre {
            background-color: #f9fafb;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
        }
        .prose pre code {
            background-color: transparent;
            padding: 0;
        }
        .prose blockquote {
            border-left: 4px solid #e5e7eb;
            padding-left: 1rem;
            font-style: italic;
            color: #6b7280;
        }
        .prose ul, .prose ol {
            margin: 0.5rem 0;
            padding-left: 1.5rem;
        }
        .prose li {
            margin: 0.25rem 0;
        }
        .file-upload-zone:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .drag-over {
            border-color: #667eea !important;
            background-color: #f0f4ff !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="chat-container min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 px-6 py-4">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <!-- Hizo Logo -->
                        <div class="bg-white rounded-lg p-2 shadow-md">
                            <svg width="32" height="32" viewBox="0 0 32 32" class="text-purple-600">
                                <text x="2" y="20" font-family="Arial, sans-serif" font-size="12" font-weight="bold" fill="#8B5FBF">Hizo</text>
                                <circle cx="26" cy="16" r="4" fill="#6366F1"/>
                                <circle cx="28" cy="12" r="2" fill="#3B82F6"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-white text-xl font-bold">Hizo AI Assistant</h1>
                            <p class="text-white/80 text-sm">Your African Payment Helper - Connecting Africa with every conversation</p>
                        </div>
                    </div>
                    <div class="ml-auto">
                        <div class="flex items-center space-x-2 text-white/60 text-xs">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Secure & Fast</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat Messages Area -->
            <div id="chatMessages" class="h-96 overflow-y-auto p-6 space-y-4 bg-gray-50">
                <div class="message-bubble flex items-start space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div class="bg-white rounded-xl px-4 py-3 shadow-sm max-w-xs">
                        <p class="text-gray-800">Hello! I'm your Hizo AI Assistant 🌍 I'm here to help you with African payment solutions, travel-ready payments, and any questions you have. You can also upload files for analysis. How can I assist you today?</p>
                    </div>
                </div>
            </div>

            <!-- File Upload Area -->
            <div class="px-6 py-4 border-t border-gray-200">
                <div id="fileUploadZone" class="file-upload-zone border-2 border-dashed border-gray-300 rounded-xl p-4 text-center cursor-pointer mb-4">
                    <input type="file" id="fileInput" multiple accept=".txt,.pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.csv,.json,.xml" class="hidden">
                    <div class="flex flex-col items-center space-y-2">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        <p class="text-gray-600 text-sm">
                            <span class="font-medium">Click to upload</span> or drag and drop files here
                        </p>
                        <p class="text-gray-400 text-xs">Supports: TXT, PDF, DOC, Images, CSV, JSON, XML (max 10MB each)</p>
                    </div>
                </div>

                <!-- Selected Files Display -->
                <div id="selectedFiles" class="hidden mb-4">
                    <div class="flex flex-wrap gap-2" id="fileList"></div>
                </div>
            </div>

            <!-- Message Input Area -->
            <div class="px-6 pb-6">
                <form id="chatForm" class="flex space-x-3">
                    <div class="flex-1 relative">
                        <textarea 
                            id="messageInput" 
                            placeholder="Type your message here..." 
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"
                            rows="1"
                        ></textarea>
                    </div>
                    <button 
                        type="submit" 
                        id="sendButton"
                        class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all duration-200 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span>Send</span>
                    </button>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="bg-gray-50 border-t px-6 py-3">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <div class="flex items-center space-x-2">
                        <span>Powered by</span>
                        <span class="font-semibold text-purple-600">Hizo Technology Limited</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span>🌍 Connecting Africa</span>
                        <span>🔒 Secure & Fast</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        class ChatApp {
            constructor() {
                this.chatMessages = document.getElementById('chatMessages');
                this.messageInput = document.getElementById('messageInput');
                this.sendButton = document.getElementById('sendButton');
                this.chatForm = document.getElementById('chatForm');
                this.fileInput = document.getElementById('fileInput');
                this.fileUploadZone = document.getElementById('fileUploadZone');
                this.selectedFiles = document.getElementById('selectedFiles');
                this.fileList = document.getElementById('fileList');
                this.selectedFilesData = [];

                this.initializeEventListeners();
                this.setupCSRF();
            }

            setupCSRF() {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                window.axios = window.axios || {};
                window.axios.defaults = window.axios.defaults || {};
                window.axios.defaults.headers = window.axios.defaults.headers || {};
                window.axios.defaults.headers.common = window.axios.defaults.headers.common || {};
                window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
            }

            initializeEventListeners() {
                // Form submission
                this.chatForm.addEventListener('submit', (e) => this.handleSubmit(e));

                // File upload events
                this.fileUploadZone.addEventListener('click', () => this.fileInput.click());
                this.fileInput.addEventListener('change', (e) => this.handleFileSelect(e));

                // Drag and drop
                this.fileUploadZone.addEventListener('dragover', (e) => this.handleDragOver(e));
                this.fileUploadZone.addEventListener('dragleave', (e) => this.handleDragLeave(e));
                this.fileUploadZone.addEventListener('drop', (e) => this.handleDrop(e));

                // Auto-resize textarea
                this.messageInput.addEventListener('input', () => this.autoResizeTextarea());

                // Enter key to send (Shift+Enter for new line)
                this.messageInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        this.chatForm.dispatchEvent(new Event('submit'));
                    }
                });
            }

            handleSubmit(e) {
                e.preventDefault();
                const message = this.messageInput.value.trim();
                
                if (!message && this.selectedFilesData.length === 0) {
                    return;
                }

                this.addUserMessage(message || 'File upload', this.selectedFilesData);
                this.sendMessage(message, this.selectedFilesData);
                
                this.messageInput.value = '';
                this.clearSelectedFiles();
                this.autoResizeTextarea();
            }

            async sendMessage(message, files) {
                this.setSendingState(true);
                this.addTypingIndicator();

                try {
                    const formData = new FormData();
                    formData.append('message', message);
                    
                    files.forEach((file, index) => {
                        formData.append(`files[${index}]`, file.file);
                    });

                    console.log('Sending message with files:', files.length);
                    console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                    const response = await fetch('/chat/send', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);

                    if (!response.ok) {
                        const errorText = await response.text();
                        console.error('Response error:', errorText);
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    this.removeTypingIndicator();

                    if (data.success) {
                        this.addAIMessage(data.response, data.files);
                    } else {
                        this.addErrorMessage(data.error || 'Something went wrong');
                    }
                } catch (error) {
                    this.removeTypingIndicator();
                    this.addErrorMessage('Network error occurred: ' + error.message);
                    console.error('Error:', error);
                } finally {
                    this.setSendingState(false);
                }
            }

            addUserMessage(message, files) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message-bubble flex items-start space-x-3 justify-end';
                
                let filesHtml = '';
                if (files.length > 0) {
                    filesHtml = `
                        <div class="mt-2 space-y-1">
                            ${files.map(file => `
                                <div class="bg-indigo-50 px-2 py-1 rounded text-xs text-indigo-700 flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>${file.name}</span>
                                </div>
                            `).join('')}
                        </div>
                    `;
                }

                messageDiv.innerHTML = `
                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 text-white rounded-xl px-4 py-3 shadow-sm max-w-xs">
                        <p>${this.escapeHtml(message)}</p>
                        ${filesHtml}
                    </div>
                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                `;

                this.chatMessages.appendChild(messageDiv);
                this.scrollToBottom();
            }

            addAIMessage(message, files = []) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message-bubble flex items-start space-x-3';
                
                let filesHtml = '';
                if (files && files.length > 0) {
                    filesHtml = `
                        <div class="mt-2 space-y-1">
                            ${files.map(file => `
                                <div class="bg-green-50 px-2 py-1 rounded text-xs text-green-700 flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Processed: ${file.name}</span>
                                </div>
                            `).join('')}
                        </div>
                    `;
                }

                messageDiv.innerHTML = `
                    <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div class="bg-white rounded-xl px-4 py-3 shadow-sm max-w-xs">
                        <div class="text-gray-800 prose prose-sm max-w-none">${this.renderMarkdown(message)}</div>
                        ${filesHtml}
                    </div>
                `;

                this.chatMessages.appendChild(messageDiv);
                this.scrollToBottom();
            }

            addErrorMessage(message) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message-bubble flex items-center justify-center';
                messageDiv.innerHTML = `
                    <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded-xl text-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span>${this.escapeHtml(message)}</span>
                        </div>
                    </div>
                `;
                this.chatMessages.appendChild(messageDiv);
                this.scrollToBottom();
            }

            addTypingIndicator() {
                const typingDiv = document.createElement('div');
                typingDiv.id = 'typingIndicator';
                typingDiv.className = 'message-bubble flex items-start space-x-3';
                typingDiv.innerHTML = `
                    <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div class="bg-white rounded-xl px-4 py-3 shadow-sm">
                        <div class="typing-indicator flex space-x-1">
                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-pulse"></div>
                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                        </div>
                    </div>
                `;
                this.chatMessages.appendChild(typingDiv);
                this.scrollToBottom();
            }

            removeTypingIndicator() {
                const typingIndicator = document.getElementById('typingIndicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }
            }

            handleFileSelect(e) {
                this.processFiles(e.target.files);
            }

            handleDragOver(e) {
                e.preventDefault();
                this.fileUploadZone.classList.add('drag-over');
            }

            handleDragLeave(e) {
                e.preventDefault();
                this.fileUploadZone.classList.remove('drag-over');
            }

            handleDrop(e) {
                e.preventDefault();
                this.fileUploadZone.classList.remove('drag-over');
                this.processFiles(e.dataTransfer.files);
            }

            processFiles(files) {
                Array.from(files).forEach(file => {
                    if (file.size <= 10 * 1024 * 1024) { // 10MB limit
                        this.selectedFilesData.push({
                            file: file,
                            name: file.name,
                            size: this.formatFileSize(file.size)
                        });
                    }
                });
                this.updateFileDisplay();
            }

            updateFileDisplay() {
                if (this.selectedFilesData.length > 0) {
                    this.selectedFiles.classList.remove('hidden');
                    this.fileList.innerHTML = this.selectedFilesData.map((file, index) => `
                        <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm flex items-center space-x-2">
                            <span>${file.name} (${file.size})</span>
                            <button type="button" onclick="chatApp.removeFile(${index})" class="text-blue-600 hover:text-blue-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    `).join('');
                } else {
                    this.selectedFiles.classList.add('hidden');
                }
            }

            removeFile(index) {
                this.selectedFilesData.splice(index, 1);
                this.updateFileDisplay();
            }

            clearSelectedFiles() {
                this.selectedFilesData = [];
                this.fileInput.value = '';
                this.updateFileDisplay();
            }

            setSendingState(sending) {
                this.sendButton.disabled = sending;
                this.messageInput.disabled = sending;
            }

            autoResizeTextarea() {
                this.messageInput.style.height = 'auto';
                this.messageInput.style.height = Math.min(this.messageInput.scrollHeight, 120) + 'px';
            }

            scrollToBottom() {
                this.chatMessages.scrollTop = this.chatMessages.scrollHeight;
            }

            formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            renderMarkdown(text) {
                if (typeof marked !== 'undefined') {
                    // Configure marked for safe HTML
                    marked.setOptions({
                        breaks: true,
                        gfm: true,
                        sanitize: false // We'll handle sanitization ourselves
                    });
                    return marked.parse(text);
                }
                // Fallback to basic formatting if marked isn't loaded
                return this.basicMarkdownFormat(text);
            }

            basicMarkdownFormat(text) {
                return text
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*(.*?)\*/g, '<em>$1</em>')
                    .replace(/`(.*?)`/g, '<code class="bg-gray-100 px-1 rounded">$1</code>')
                    .replace(/\n/g, '<br>');
            }
        }

        // Initialize the chat app when the page loads
        document.addEventListener('DOMContentLoaded', () => {
            window.chatApp = new ChatApp();
        });
    </script>
</body>
</html>
