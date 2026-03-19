<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager Terminal</title>
    <style>
        body { background: #0f172a; color: #f8fafc; font-family: 'Consolas', 'Monaco', monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .terminal { width: 95%; max-width: 900px; height: 600px; background: #000; border-radius: 8px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); display: flex; flex-direction: column; border: 1px solid #334155; }
        .terminal-header { background: #1e293b; padding: 12px; display: flex; gap: 8px; border-bottom: 1px solid #334155; }
        .dot { width: 12px; height: 12px; border-radius: 50%; }
        .red { background: #ff5f56; } .yellow { background: #ffbd2e; } .green { background: #27c93f; }
        .output { flex: 1; padding: 20px; overflow-y: auto; white-space: pre-wrap; line-height: 1.5; font-size: 15px; color: #fff; }
        .input-line { display: flex; padding: 15px 20px; background: #000; border-top: 1px solid #334155; }
        .prompt { margin-right: 10px; color: #27c93f; font-weight: bold; }
        input { background: transparent; border: none; color: #fff; outline: none; flex: 1; font-family: inherit; font-size: 15px; }
        .back-link { position: fixed; top: 20px; left: 20px; color: #64748b; text-decoration: none; font-size: 13px; font-weight: 500; }
        .back-link:hover { color: #fff; }
        
        /* ANSI Color Mapping */
        .ansi-36 { color: #22d3ee; font-weight: bold; } /* Cyan */
        .ansi-34 { color: #60a5fa; } /* Blue */
        .ansi-33 { color: #fbbf24; } /* Yellow */
        .ansi-32 { color: #4ade80; } /* Green */
        .ansi-31 { color: #f87171; } /* Red */
    </style>
</head>
<body>
    <a href="../index.php" class="back-link">← Return to Portal</a>
    <div class="terminal">
        <div class="terminal-header">
            <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
        </div>
        <div id="terminal-output" class="output"></div>
        <div class="input-line">
            <span class="prompt">> </span>
            <input type="text" id="terminal-input" autofocus autocomplete="off">
        </div>
    </div>

    <script>
        const input = document.getElementById('terminal-input');
        const output = document.getElementById('terminal-output');

        function parseAnsi(text) {
            return text
                .replace(/\033\[1;36m/g, '<span class="ansi-36">')
                .replace(/\033\[34m/g, '<span class="ansi-34">')
                .replace(/\033\[1;33m/g, '<span class="ansi-33">')
                .replace(/\033\[1;32m/g, '<span class="ansi-32">')
                .replace(/\033\[1;31m/g, '<span class="ansi-31">')
                .replace(/\033\[0m/g, '</span>');
        }

        async function sendCommand(cmd = '') {
            try {
                const response = await fetch('process.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `command=${encodeURIComponent(cmd)}`
                });
                const text = await response.text();
                output.innerHTML += parseAnsi(text);
                output.scrollTop = output.scrollHeight;
            } catch (err) {
                output.innerHTML += `\n<span class="ansi-31">Error: Connection failed.</span>`;
            }
        }

        // Initialize with Menu
        sendCommand('init');

        input.addEventListener('keydown', async (e) => {
            if (e.key === 'Enter') {
                const cmd = input.value.trim();
                input.value = '';
                output.innerHTML += `\n<span style="color:#27c93f">></span> ${cmd}\n`;
                await sendCommand(cmd);
            }
        });
    </script>
</body>
</html>