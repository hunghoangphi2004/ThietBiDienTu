<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Cloudinary</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        .upload-area {
            border: 3px dashed #667eea;
            border-radius: 15px;
            padding: 40px 20px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #764ba2;
            background: #f8f9ff;
        }
        input[type="file"] {
            display: none;
        }
        .upload-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
            width: 100%;
            transition: transform 0.2s;
        }
        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .uploaded-image {
            margin-top: 20px;
            text-align: center;
        }
        .uploaded-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .url-box {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            margin: 10px 0;
            word-break: break-all;
            font-size: 12px;
        }
        .file-name {
            margin-top: 10px;
            color: #667eea;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📤 Upload to Cloudinary</h1>

        @if(session('success'))
            <div class="message success">
                ✅ {{ session('success') }}
            </div>
            @if(session('url'))
                <div class="url-box">
                    <strong>URL:</strong><br>
                    <a href="{{ session('url') }}" target="_blank">{{ session('url') }}</a>
                </div>
                <div class="uploaded-image">
                    <img src="{{ session('url') }}" alt="Uploaded">
                </div>
            @endif
        @endif

        @if(session('error'))
            <div class="message error">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="message error">
                @foreach($errors->all() as $error)
                    ❌ {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                <p style="font-size: 48px; margin-bottom: 10px;">📁</p>
                <p style="color: #667eea; font-weight: 600;">Click để chọn ảnh</p>
                <p style="color: #999; font-size: 14px; margin-top: 5px;">JPG, PNG, GIF (Max 2MB)</p>
                <div class="file-name" id="fileName"></div>
            </div>
            <input type="file" name="file" id="fileInput" accept="image/*" required onchange="showFileName(this)">
            <button type="submit" class="upload-btn">🚀 Upload ngay</button>
        </form>
    </div>

    <script>
        function showFileName(input) {
            const fileName = input.files[0]?.name;
            document.getElementById('fileName').textContent = fileName ? `📎 ${fileName}` : '';
        }
    </script>
</body>
</html>