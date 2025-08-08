# AI Chat System Setup Guide

This Laravel application features a beautiful AI chat interface with file upload capabilities using Prism PHP.

## Features

✨ **Modern Chat Interface** - Beautiful gradient design with smooth animations  
📁 **File Upload Support** - Drag & drop or click to upload files (TXT, PDF, DOC, Images, etc.)  
🤖 **AI Integration** - Powered by Prism PHP with support for OpenAI, Anthropic, and more  
📱 **Responsive Design** - Works perfectly on desktop and mobile devices  
⚡ **Real-time Streaming** - Typing indicators and smooth message flow  

## Quick Setup

### 1. Install Dependencies
```bash
composer install
npm install && npm run build
```

### 2. Configure Environment
Copy the AI configuration to your `.env` file:

```env
# AI Configuration
OPENAI_API_KEY=your_openai_api_key_here
OPENAI_URL=https://api.openai.com/v1

# Alternative providers (optional)
# ANTHROPIC_API_KEY=your_anthropic_api_key_here
# GEMINI_API_KEY=your_gemini_api_key_here
```

### 3. Setup Storage
```bash
php artisan storage:link
```

### 4. Run the Application
```bash
php artisan serve
```

Visit `http://localhost:8000` to see your AI chat system!

## Usage

1. **Text Chat**: Type your message and press Enter or click Send
2. **File Upload**: Drag files onto the upload zone or click to browse
3. **Multiple Files**: Upload up to 5 files at once (10MB max each)
4. **Supported Formats**: TXT, PDF, DOC, DOCX, JPG, JPEG, PNG, GIF, CSV, JSON, XML

## Customization

### Change AI Provider
Edit `app/Http/Controllers/ChatController.php`:

```php
// Use Anthropic instead of OpenAI
$response = Prism::text()
    ->using('anthropic', 'claude-3-5-sonnet')
    ->withPrompt($prompt)
    ->generate();
```

### Modify File Limits
Update validation rules in `ChatController.php`:

```php
'files.*' => 'file|max:20480|mimes:txt,pdf,doc,docx,jpg,jpeg,png,gif,csv,json,xml',
```

### Customize UI Colors
Edit the gradient classes in `resources/views/chat/index.blade.php`:

```css
.chat-container {
    background: linear-gradient(135deg, #your-colors-here);
}
```

## API Endpoints

- `GET /` - Chat interface
- `POST /chat/send` - Send message with optional files
- `GET /chat/download` - Download uploaded files

## Troubleshooting

**File uploads not working?**
- Ensure `storage:link` has been run
- Check file permissions on `storage/app/public`

**AI not responding?**
- Verify your API key is set correctly in `.env`
- Check the Laravel logs: `tail -f storage/logs/laravel.log`

**Styling issues?**
- Run `npm run build` to compile assets
- Clear browser cache

## Security Notes

- Files are stored in `storage/app/public/chat-uploads/`
- File types are restricted by validation
- CSRF protection is enabled for all requests
- Consider adding rate limiting for production use

## License

This project is open-sourced software licensed under the MIT license.
