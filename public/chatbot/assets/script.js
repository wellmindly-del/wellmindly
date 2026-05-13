// ==========================================
// Chat Engine
// ==========================================

let conversationHistory = [];
let isStreaming = false;
let currentController = null;
let currentRawMarkdown = '';

const chatContainer = document.getElementById('chatContainer');
const emptyState = document.getElementById('emptyState');
const messagesWrapper = document.getElementById('messagesWrapper');
const messageInput = document.getElementById('messageInput');
const sendButton = document.getElementById('sendButton');
const stopButton = document.getElementById('stopButton');
const newChatBtn = document.getElementById('newChatBtn');

// ==========================================
// MARKDOWN PARSER — Robust, No Symbol Leakage
// ==========================================

function escapeHtml(text) {
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function parseMarkdown(raw) {
    if (!raw) return '';

    // Normalize line endings
    let text = raw.replace(/\r\n/g, '\n').replace(/\r/g, '\n');

    // ── 1. Extract & protect fenced code blocks ──
    const codeBlocks = [];
    text = text.replace(/```([^\n]*)\n([\s\S]*?)```/g, (_, lang, code) => {
        const idx = codeBlocks.length;
        codeBlocks.push({ lang: lang.trim() || 'code', code: code.replace(/\n$/, '') });
        return `\x00CB${idx}\x00`;
    });

    // ── 2. Extract & protect inline code ──
    const inlineCodes = [];
    text = text.replace(/`([^`\n]+?)`/g, (_, code) => {
        const idx = inlineCodes.length;
        inlineCodes.push(code);
        return `\x00IC${idx}\x00`;
    });

    // ── 3. Process block-level elements line by line ──
    const lines = text.split('\n');
    const output = [];
    let i = 0;

    while (i < lines.length) {
        const line = lines[i];

        // Code block placeholder
        if (/^\x00CB(\d+)\x00$/.test(line.trim())) {
            const idx = parseInt(line.match(/\x00CB(\d+)\x00/)[1]);
            output.push(renderCodeBlock(codeBlocks[idx].lang, codeBlocks[idx].code));
            i++;
            continue;
        }

        // Headings
        const h4 = line.match(/^####\s+(.+)$/);
        const h3 = line.match(/^###\s+(.+)$/);
        const h2 = line.match(/^##\s+(.+)$/);
        const h1 = line.match(/^#\s+(.+)$/);
        if (h4) { output.push(`<h4>${inlineFormat(h4[1], inlineCodes)}</h4>`); i++; continue; }
        if (h3) { output.push(`<h3>${inlineFormat(h3[1], inlineCodes)}</h3>`); i++; continue; }
        if (h2) { output.push(`<h2>${inlineFormat(h2[1], inlineCodes)}</h2>`); i++; continue; }
        if (h1) { output.push(`<h1>${inlineFormat(h1[1], inlineCodes)}</h1>`); i++; continue; }

        // Horizontal rule
        if (/^[\s]*[-*_]{3,}[\s]*$/.test(line)) {
            output.push('<hr>');
            i++;
            continue;
        }

        // Blockquote — collect all consecutive > lines
        if (/^>/.test(line)) {
            const bqLines = [];
            while (i < lines.length && /^>/.test(lines[i])) {
                bqLines.push(lines[i].replace(/^>\s?/, ''));
                i++;
            }
            const inner = parseMarkdown(bqLines.join('\n'));
            output.push(`<blockquote>${inner}</blockquote>`);
            continue;
        }

        // Unordered list — collect all consecutive ul items
        if (/^[ \t]*[-*+]\s+/.test(line)) {
            const listLines = [];
            while (i < lines.length && /^[ \t]*[-*+]\s+/.test(lines[i])) {
                listLines.push(lines[i]);
                i++;
            }
            output.push(buildUL(listLines, inlineCodes));
            continue;
        }

        // Ordered list — collect all consecutive ol items
        if (/^[ \t]*\d+\.\s+/.test(line)) {
            const listLines = [];
            while (i < lines.length && /^[ \t]*\d+\.\s+/.test(lines[i])) {
                listLines.push(lines[i]);
                i++;
            }
            output.push(buildOL(listLines, inlineCodes));
            continue;
        }

        // Table — detect header | sep | rows
        if (/\|/.test(line) && i + 1 < lines.length && /^\|?[\s:|-]+\|/.test(lines[i + 1])) {
            const tableLines = [];
            while (i < lines.length && /\|/.test(lines[i])) {
                tableLines.push(lines[i]);
                i++;
            }
            output.push(buildTable(tableLines, inlineCodes));
            continue;
        }

        // Empty line — paragraph break
        if (line.trim() === '') {
            output.push('');
            i++;
            continue;
        }

        // Regular paragraph line
        output.push(inlineFormat(line, inlineCodes));
        i++;
    }

    // ── 5. Group paragraph lines into <p> tags ──
    const html = groupParagraphs(output);

    // ── 6. Restore code blocks ──
    let result = html;
    codeBlocks.forEach((block, idx) => {
        result = result.replace(
            new RegExp(`<p>\\s*\x00CB${idx}\x00\\s*<\\/p>`),
            renderCodeBlock(block.lang, block.code)
        );
        result = result.replace(
            new RegExp(`\x00CB${idx}\x00`),
            renderCodeBlock(block.lang, block.code)
        );
    });

    // ── 7. Restore inline code ──
    inlineCodes.forEach((code, idx) => {
        result = result.replace(
            new RegExp(`\x00IC${idx}\x00`, 'g'),
            `<code class="inline-code">${escapeHtml(code)}</code>`
        );
    });

    return result.trim();
}



// ── Group consecutive non-block lines into <p> elements ──
function groupParagraphs(parts) {
    const blockTags = /^<(h[1-6]|ul|ol|blockquote|table|div|hr|pre|figure|section|article)/i;
    const result = [];
    let pBuf = [];

    const flushP = () => {
        if (pBuf.length) {
            const inner = pBuf.join('<br>').trim();
            if (inner) result.push(`<p>${inner}</p>`);
            pBuf = [];
        }
    };

    for (const part of parts) {
        if (part === '') {
            flushP();
        } else if (blockTags.test(part) || /^\x00CB\d+\x00$/.test(part)) {
            flushP();
            result.push(part);
        } else {
            pBuf.push(part);
        }
    }
    flushP();
    return result.join('\n');
}

// ── Inline formatting (applied to a single line of text) ──
function inlineFormat(text, inlineCodes) {
    // Protect inline code placeholders during formatting
    let t = text;

    // Highlight ==text==
    t = t.replace(/==(.+?)==/g, '<mark>$1</mark>');

    // Bold + italic ***text***
    t = t.replace(/\*\*\*(.+?)\*\*\*/g, '<strong><em>$1</em></strong>');

    // Bold **text**
    t = t.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

    // Italic *text* (not inside **)
    t = t.replace(/(?<!\*)\*([^*\n]+?)\*(?!\*)/g, '<em>$1</em>');

    // Italic _text_
    t = t.replace(/(?<!_)_([^_\n]+?)_(?!_)/g, '<em>$1</em>');

    // Bold __text__
    t = t.replace(/__([^_\n]+?)__/g, '<strong>$1</strong>');

    // Strikethrough ~~text~~
    t = t.replace(/~~(.+?)~~/g, '<del>$1</del>');

    // Images before links
    t = t.replace(/!\[([^\]]*)\]\(([^)]+)\)/g, '<img src="$2" alt="$1" loading="lazy">');

    // Links [text](url)
    t = t.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>');

    return t;
}

// ── Unordered list builder ──
function buildUL(lines, inlineCodes) {
    const items = lines.map(line => {
        const content = line.replace(/^[ \t]*[-*+]\s+/, '');
        return `<li>${inlineFormat(content, inlineCodes)}</li>`;
    });
    return `<ul>${items.join('')}</ul>`;
}

// ── Ordered list builder ──
function buildOL(lines, inlineCodes) {
    const items = lines.map(line => {
        const content = line.replace(/^[ \t]*\d+\.\s+/, '');
        return `<li>${inlineFormat(content, inlineCodes)}</li>`;
    });
    return `<ol>${items.join('')}</ol>`;
}

// ── Table builder ──
function buildTable(lines, inlineCodes) {
    if (lines.length < 3) return lines.join('\n');
    const parseRow = row => row.split('|').map(c => c.trim()).filter((c, i, a) => i !== 0 || c !== '').filter((c, i, a) => i !== a.length - 1 || c !== '');
    const headers = parseRow(lines[0]);
    const body = lines.slice(2);
    let t = '<div class="table-wrapper"><table><thead><tr>';
    headers.forEach(h => t += `<th>${inlineFormat(h, inlineCodes)}</th>`);
    t += '</tr></thead><tbody>';
    body.forEach(row => {
        const cells = parseRow(row);
        t += '<tr>';
        cells.forEach(c => t += `<td>${inlineFormat(c, inlineCodes)}</td>`);
        t += '</tr>';
    });
    t += '</tbody></table></div>';
    return t;
}

// ── Code block renderer ──
function renderCodeBlock(lang, code) {
    const escaped = escapeHtml(code);
    const id = 'cb-' + Math.random().toString(36).substr(2, 9);
    const highlighted = highlightSyntax(escaped, lang);
    return `<div class="code-block-wrapper">
        <div class="code-block-header">
            <span class="code-language">${escapeHtml(lang)}</span>
            <button class="copy-btn" onclick="copyCode('${id}',this)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                <span>Copy</span>
            </button>
        </div>
        <div class="code-block-body">
            <pre id="${id}"><code>${highlighted}</code></pre>
        </div>
    </div>`;
}

// ── Syntax highlighting ──
function highlightSyntax(code, lang) {
    const keywords = {
        javascript: /\b(const|let|var|function|return|if|else|for|while|do|switch|case|break|continue|new|this|class|extends|import|export|default|from|try|catch|finally|throw|async|await|typeof|instanceof|null|undefined|true|false|void|delete|in|of)\b/g,
        typescript: /\b(const|let|var|function|return|if|else|for|while|switch|case|break|new|this|class|extends|implements|interface|type|enum|import|export|from|async|await|null|undefined|true|false|string|number|boolean|any|void|never|readonly|public|private|protected|static)\b/g,
        python:     /\b(def|class|import|from|return|if|elif|else|for|while|try|except|finally|with|as|lambda|yield|pass|break|continue|del|global|nonlocal|raise|assert|None|True|False|self|super|print|len|range|type|isinstance)\b/g,
        php:        /\b(function|class|return|if|elseif|else|for|foreach|while|do|switch|case|break|continue|echo|print|new|null|true|false|array|isset|empty|unset|require|require_once|include|include_once|use|namespace|public|private|protected|static|abstract|interface|extends|implements)\b/g,
        css:        /\b(color|background|background-color|margin|padding|border|font|font-size|font-weight|display|flex|grid|position|width|height|min-width|max-width|transition|transform|animation|opacity|overflow|cursor|box-shadow|border-radius|z-index|top|left|right|bottom|content|visibility)\b/g,
        sql:        /\b(SELECT|FROM|WHERE|INSERT|INTO|VALUES|UPDATE|SET|DELETE|CREATE|DROP|ALTER|TABLE|DATABASE|INDEX|JOIN|LEFT|RIGHT|INNER|OUTER|ON|AND|OR|NOT|IN|BETWEEN|LIKE|ORDER|BY|GROUP|HAVING|LIMIT|OFFSET|AS|DISTINCT|COUNT|SUM|AVG|MIN|MAX|NULL|IS|EXISTS|UNION|ALL|PRIMARY|KEY|FOREIGN|REFERENCES|CASCADE)\b/gi,
        html:       /(&lt;\/?)([\w-]+)([^&]*?)(\/?&gt;)/g,
        bash:       /\b(echo|export|if|then|else|elif|fi|for|do|done|while|case|esac|function|return|exit|cd|ls|mkdir|rm|cp|mv|grep|awk|sed|cat|head|tail|chmod|chown|sudo|apt|npm|pip|git|curl|wget)\b/g,
        ruby:       /\b(def|class|module|return|if|elsif|else|unless|for|while|do|end|begin|rescue|ensure|yield|require|require_relative|include|extend|attr|attr_reader|attr_writer|attr_accessor|nil|true|false|self|super|new|puts|print|p)\b/g,
        java:       /\b(public|private|protected|static|final|abstract|class|interface|extends|implements|return|if|else|for|while|do|switch|case|break|continue|new|this|super|null|true|false|void|int|long|double|float|boolean|String|import|package|try|catch|finally|throw|throws)\b/g,
    };

    let h = code;
    const langLower = lang.toLowerCase();

    if (langLower === 'html') {
        h = h.replace(/(&lt;\/?)([\w-]+)([^&gt;]*?)(\/?&gt;)/g, (_, open, tag, attrs, close) => {
            return `${open}<span class="syn-kw">${tag}</span>${attrs}${close}`;
        });
    } else if (keywords[langLower]) {
        h = h.replace(keywords[langLower], '<span class="syn-kw">$&</span>');
    }

    // Strings (double and single quotes) — skip if inside a placeholder
    h = h.replace(/("(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*')/g, (m) => {
        if (m.includes('<span')) return m;
        return `<span class="syn-str">${m}</span>`;
    });

    // Comments
    h = h.replace(/(\/\/[^\n]*|#[^\n]*)/g, (m) => {
        if (m.includes('<span')) return m;
        return `<span class="syn-cmt">${m}</span>`;
    });
    h = h.replace(/(\/\*[\s\S]*?\*\/)/g, (m) => {
        if (m.includes('<span')) return m;
        return `<span class="syn-cmt">${m}</span>`;
    });

    // Numbers
    h = h.replace(/\b(\d+\.?\d*)\b/g, (m, n) => {
        return `<span class="syn-num">${n}</span>`;
    });

    return h;
}

// ==========================================
// COPY FUNCTIONS
// ==========================================

function copyCode(id, btn) {
    const el = document.getElementById(id);
    if (!el) return;
    navigator.clipboard.writeText(el.textContent).then(() => {
        btn.querySelector('span').textContent = 'Copied!';
        btn.classList.add('copied');
        setTimeout(() => {
            btn.querySelector('span').textContent = 'Copy';
            btn.classList.remove('copied');
        }, 2000);
    });
}

function copyMessage(btn) {
    const bubble = btn.closest('.msg-body').querySelector('.msg-bubble');
    navigator.clipboard.writeText(bubble.textContent).then(() => {
        btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Copied`;
        btn.classList.add('copied');
        setTimeout(() => {
            btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> Copy`;
            btn.classList.remove('copied');
        }, 2000);
    });
}

// ==========================================
// MESSAGE UI
// ==========================================

function createMessageRow(role, content, streaming = false) {
    const row = document.createElement('div');
    row.className = `msg-row ${role}`;

    const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const parsed = streaming ? '' : parseMarkdown(content);
    const cursor = streaming ? '<span class="cursor"></span>' : '';

    // row.innerHTML = `
    //     <div class="msg-group">
    //         <div class="msg-avatar ${role}">
    //             ${role === 'user'
    //                 ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>'
    //                 : '<img width="18" height="18" style="" src="'+botimg+'">'}
    //         </div>
    //         <div class="msg-body">
    //             <div class="msg-label">${role === 'user' ? 'You' : botname } <span class="msg-time">${time}</span></div>
    //             <div class="msg-bubble"${streaming ? ' id="streaming-bubble"' : ''}>${parsed}${cursor}</div>
    //             ${role === 'assistant' && !streaming ? createActions() : ''}
    //         </div>
    //     </div>
    // `;

    row.innerHTML = `
        <div class="msg-group">
            <div class="msg-avatar ${role}">
             ${  role === 'user'
                ? `<div class="avatar user-avatar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                   </div>`
                : `<div class="avatar bot-avatar">
                        <img src="${botimg}" />
                   </div>`
            }

            </div>
            <div class="msg-body">
                <div class="msg-label">${role === 'user' ? 'You' : botname } <span class="msg-time">${time}</span></div>
                <div class="msg-bubble"${streaming ? ' id="streaming-bubble"' : ''}>${parsed}${cursor}</div>
                ${role === 'assistant' && !streaming ? createActions() : ''}
            </div>
        </div>
    `;

    return row;
}

function createActions() {
    return `<div class="msg-actions">
        <button class="act-btn" onclick="copyMessage(this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            Copy
        </button>
        <button class="act-btn" onclick="regenerateMessage()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
            Regenerate
        </button>
    </div>`;
}

function addMessage(role, content) {
    showChat();
    messagesWrapper.appendChild(createMessageRow(role, content));
    scrollToBottom();
}

function addStreamingBubble() {
    showChat();
    messagesWrapper.appendChild(createMessageRow('assistant', '', true));
    scrollToBottom();
    return document.getElementById('streaming-bubble');
}

// Throttle streaming re-renders for performance
let streamThrottle = null;
function updateStream(bubble, raw) {
    if (!bubble) return;
    if (streamThrottle) return;
    streamThrottle = setTimeout(() => {
        streamThrottle = null;
        if (!bubble) return;
        // During streaming, drop the last line if it looks incomplete
        // (no trailing newline = the current line is still being written)
        // This prevents half-rendered **bold or *italic markers from showing raw
        const safeRaw = trimIncomplete(raw);
        bubble.innerHTML = parseMarkdown(safeRaw) + '<span class="cursor"></span>';
        scrollToBottom();
    }, 60);
}

// Trim the last line if it appears to be an incomplete markdown token
function trimIncomplete(text) {
    const lines = text.split('\n');
    if (lines.length <= 1) return text;
    const last = lines[lines.length - 1];
    // Keep last line only if it has no unclosed markers
    const openMarkers = (last.match(/\*\*\*/g)||[]).length % 2 !== 0 ||
                        (last.match(/(?<!\*)\*\*(?!\*)/g)||[]).length % 2 !== 0 ||
                        (last.match(/(?<![*])\*(?![*])/g)||[]).length % 2 !== 0 ||
                        (last.match(/`[^`]*$/)||[]).length > 0;
    if (openMarkers) {
        // Drop the incomplete last line — it'll reappear once complete
        return lines.slice(0, -1).join('\n');
    }
    return text;
}

function finalizeStream(bubble, raw) {
    if (streamThrottle) {
        clearTimeout(streamThrottle);
        streamThrottle = null;
    }
    if (!bubble) return;
    bubble.innerHTML = parseMarkdown(raw);
    bubble.removeAttribute('id');

    const body = bubble.closest('.msg-body');
    if (body && !body.querySelector('.msg-actions')) {
        body.insertAdjacentHTML('beforeend', createActions());
    }
}

// ==========================================
// REGENERATE
// ==========================================
function regenerateMessage() {
    if (isStreaming || conversationHistory.length < 2) return;

    conversationHistory.pop();
    const allAssistant = messagesWrapper.querySelectorAll('.msg-row.assistant');
    if (allAssistant.length) allAssistant[allAssistant.length - 1].remove();

    const lastUser = conversationHistory[conversationHistory.length - 1];
    if (lastUser && lastUser.role === 'user') {
        conversationHistory.pop();
        const allUser = messagesWrapper.querySelectorAll('.msg-row.user');
        if (allUser.length) allUser[allUser.length - 1].remove();
        messageInput.value = lastUser.content;
        sendMessage();
    }
}

// ==========================================
// UI HELPERS
// ==========================================

function showChat() {
    emptyState.classList.add('hidden');
    messagesWrapper.classList.add('active');
    newChatBtn.classList.remove('hidden');
}

function scrollToBottom() {
    requestAnimationFrame(() => {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    });
}

function setLoading(on) {
    isStreaming = on;
    sendButton.classList.toggle('hidden', on);
    stopButton.classList.toggle('hidden', !on);
    messageInput.disabled = on;
    if (!on) messageInput.focus();
}

function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 150) + 'px';
    sendButton.disabled = !el.value.trim();
}

function handleKeyDown(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        if (!isStreaming && messageInput.value.trim()) sendMessage();
    }
}

messageInput.addEventListener('input', function () {
    sendButton.disabled = !this.value.trim();
    autoResize(this);
});

function useSuggestion(text) {
    messageInput.value = text;
    autoResize(messageInput);
    sendButton.disabled = false;
    sendMessage();
}

function startNewChat() {
    if (isStreaming) stopStreaming();
    conversationHistory = [];
    messagesWrapper.innerHTML = '';
    messagesWrapper.classList.remove('active');
    emptyState.classList.remove('hidden');
    newChatBtn.classList.add('hidden');
    messageInput.value = '';
    messageInput.style.height = 'auto';
    sendButton.disabled = true;
}

// ==========================================
// SEND MESSAGE + STREAM
// ==========================================

async function sendMessage() {
    const message = messageInput.value.trim();
    if (!message || isStreaming) return;

    messageInput.value = '';
    messageInput.style.height = 'auto';
    sendButton.disabled = true;

    addMessage('user', message);
    conversationHistory.push({ role: 'user', content: message });

    setLoading(true);
    currentRawMarkdown = '';
    const bubble = addStreamingBubble();

    try {
        const formData = new FormData();
        formData.append('message', message);
        formData.append('chat_id', 1);
        formData.append('history', JSON.stringify(conversationHistory));

        currentController = new AbortController();

        const res = await fetch(boturl, {
            method: 'POST',
            headers: {
        'X-CSRF-TOKEN': csrfToken, 
        'Accept': 'text/event-stream'
    },
            body: formData,
            signal: currentController.signal
        });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const reader = res.body.getReader();
        const decoder = new TextDecoder();
        let buffer = '';

        while (true) {
            const { done, value } = await reader.read();
            if (done) break;

            buffer += decoder.decode(value, { stream: true });
            const lines = buffer.split('\n');
            buffer = lines.pop() || '';

            for (const line of lines) {
                const trimmed = line.trim();
                if (!trimmed || !trimmed.startsWith('data: ')) continue;

                const payload = trimmed.slice(6);

                if (payload === '[DONE]') {
                    finalizeStream(bubble, currentRawMarkdown);
                    conversationHistory.push({ role: 'assistant', content: currentRawMarkdown });
                    setLoading(false);
                    return;
                }

                try {
                    const data = JSON.parse(payload);
                    if (data.error) {
                        bubble.innerHTML = `<div class="msg-error">⚠️ ${escapeHtml(data.error)}</div>`;
                        bubble.removeAttribute('id');
                        setLoading(false);
                        return;
                    }
                    if (data.content) {
                        currentRawMarkdown += data.content;
                        updateStream(bubble, currentRawMarkdown); 
                    }
                } catch (_) { /* skip bad JSON chunks */ }
            }
        }

        // Finalize if stream ends without [DONE]
        if (currentRawMarkdown) {
            finalizeStream(bubble, currentRawMarkdown);
            conversationHistory.push({ role: 'assistant', content: currentRawMarkdown });
        }

    } catch (err) { 
            console.log(err);
        if (err.name === 'AbortError') {
            if (currentRawMarkdown) {
                finalizeStream(bubble, currentRawMarkdown);
                conversationHistory.push({ role: 'assistant', content: currentRawMarkdown });
            } else {
                bubble.innerHTML = '<p class="msg-stopped"><em>Stopped.</em></p>';
                bubble.removeAttribute('id');
            }
        } else {
             console.error("Streaming Error:", err);
            bubble.innerHTML = `<div class="msg-error">⚠️ ${err.message}</div>`;
            bubble.removeAttribute('id');
        }
    }

    setLoading(false);
}

function stopStreaming() {
    if (currentController) {
        currentController.abort();
        currentController = null;
    }
    setLoading(false);
}

// ==========================================
window.addEventListener('load', () => messageInput.focus());