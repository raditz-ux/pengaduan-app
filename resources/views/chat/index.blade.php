<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Pengaduan #{{ $pengaduan->id }}</title>
    <style>
        body { font-family: sans-serif; margin: 20px; color: #333; background-color: #f4f7f6; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        
        .chat-container { 
            height: 450px; 
            overflow-y: scroll; 
            border: 1px solid #eee; 
            padding: 15px; 
            background: #fdfdfd;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
        }

        .bubble { 
            display: inline-block; 
            padding: 10px 14px; 
            border-radius: 15px; 
            max-width: 75%; 
            word-wrap: break-word;
            position: relative;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        /* PESAN SAYA (KANAN) */
        .msg-right { align-self: flex-end; text-align: right; margin-bottom: 15px; width: 100%; }
        .msg-right .bubble { background: #DCF8C6; border: 1px solid #bedba5; border-bottom-right-radius: 2px; }
        
        /* PESAN LAWAN (KIRI) */
        .msg-left { align-self: flex-start; text-align: left; margin-bottom: 15px; width: 100%; }
        .msg-left .bubble { background: #ffffff; border: 1px solid #ddd; border-bottom-left-radius: 2px; }

        .name { font-size: 0.75em; display: block; margin-bottom: 4px; color: #555; }
        .time { font-size: 0.65em; color: #999; margin-top: 4px; display: block; }
        
        .header-chat { margin-bottom: 20px; }
        .back-link { text-decoration: none; color: #007bff; font-size: 0.9em; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-chat">
        <a href="javascript:history.back()" class="back-link">&larr; Kembali</a>
        <h2>Diskusi Laporan #{{ $pengaduan->id }}</h2>
        <p style="background: #e9ecef; padding: 10px; border-radius: 5px; font-size: 0.9em;">
            <strong>Isi Laporan:</strong> {{ $pengaduan->isi_laporan }}
        </p>
    </div>

    <div class="chat-container">
        @forelse($chat as $c)
            @php
                // Menentukan apakah pesan dikirim oleh user yang sedang login
                $isMe = ($c->role == session('user')->level);
            @endphp

            @if($isMe)
                <div class="msg-right">
                    <small class="name"><b>Anda ({{ ucfirst($c->role) }})</b></small>
                    <span class="bubble">
                        {{ $c->isi_tanggapan }}
                    </span>
                    <small class="time">{{ $c->created_at->format('H:i') }}</small>
                </div>
            @else
                <div class="msg-left">
                    <small class="name"><b>{{ $c->petugas->nama ?? ucfirst($c->role) }}</b></small>
                    <span class="bubble">
                        {{ $c->isi_tanggapan }}
                    </span>
                    <small class="time">{{ $c->created_at->format('H:i') }}</small>
                </div>
            @endif
        @empty
            <div style="text-align: center; color: #999; margin-top: 180px;">
                Belum ada percakapan. Silakan kirim pesan pertama.
            </div>
        @endforelse
    </div>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <form method="POST" action="/chat/store" style="display: flex; gap: 10px;">
        @csrf
        <input type="hidden" name="pengaduan_id" value="{{ $pengaduan->id }}">
        <input type="text" name="isi" placeholder="Tulis pesan..." style="flex-grow: 1; padding: 12px; border: 1px solid #ddd; border-radius: 25px; outline: none;" required autofocus>
        <button type="submit" style="padding: 10px 25px; background: #28a745; color: white; border: none; border-radius: 25px; cursor: pointer; font-weight: bold;">
            Kirim
        </button>
    </form>
</div>

<script>
    // Scroll otomatis ke bawah
    const chatBox = document.querySelector('.chat-container');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

</body>
</html>