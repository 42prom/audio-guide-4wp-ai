/**
 * Audio Guide 4 WP + AI — fullscreen chat widget.
 *
 * Flow:
 *   1. User picks language (EN/RU).
 *   2. Welcome message + suggestion list rendered in chosen language.
 *   3. Suggestion click → user bubble + bot bubble with audio play button.
 *   4. Free text → POST to server → AI response in bot bubble.
 *
 * Mobile keyboard: visualViewport API resizes the root so the header
 * stays visible and the input bar sits exactly above the keyboard.
 */
(function () {
    'use strict';

    if (typeof window.agwpai === 'undefined') {
        return;
    }
    var CFG = window.agwpai;

    var $root        = document.getElementById('agwpai-root');
    if (!$root) return;

    var $title           = document.getElementById('agwpai-title');
    var $restart         = document.getElementById('agwpai-restart');
    var $langPicker      = document.getElementById('agwpai-lang-picker');
    var $langPrompt      = document.getElementById('agwpai-lang-prompt');
    var $chat            = document.getElementById('agwpai-chat');
    var $messages        = document.getElementById('agwpai-messages');
    var $suggestionsWrap = document.getElementById('agwpai-suggestions-wrap');
    var $suggestionsLabel = document.getElementById('agwpai-suggestions-label');
    var $suggestions     = document.getElementById('agwpai-suggestions');
    var $form            = document.getElementById('agwpai-input-bar');
    var $input           = document.getElementById('agwpai-input');
    var $send            = document.getElementById('agwpai-send');

    var STORAGE_KEY_LANG    = 'agwpai_lang';
    var STORAGE_KEY_SESSION = 'agwpai_session_id';
    var state = {
        lang: null,
        session: sessionStorage.getItem(STORAGE_KEY_SESSION) || '',
        sending: false
    };

    function init() {
        renderLangPicker();
        bindForm();
        bindViewportHandler();
        bindRestart();

        $langPrompt.textContent = CFG.lang_picker && CFG.lang_picker.prompt ? CFG.lang_picker.prompt : '';

        var saved = sessionStorage.getItem(STORAGE_KEY_LANG);
        // Validate the saved code against currently configured languages.
        // An admin may have removed a language since the user last visited.
        if (saved && CFG.i18n && CFG.i18n[saved]) {
            startConversation(saved);
        } else {
            if (saved) {
                // Stale code — clear so the user sees the picker fresh.
                sessionStorage.removeItem(STORAGE_KEY_LANG);
                sessionStorage.removeItem(STORAGE_KEY_SESSION);
            }
            $langPicker.hidden = false;
        }
    }

    function renderLangPicker() {
        var $buttons = document.getElementById('agwpai-lang-buttons');
        if (!$buttons) return;
        $buttons.innerHTML = '';

        var langs = (CFG.languages && CFG.languages.length) ? CFG.languages : [];

        // Defensive: if no languages were configured (shouldn't normally happen
        // because backend seeds EN+RU defaults), show a clear admin-targeted
        // message instead of a silent broken picker.
        if (!langs.length) {
            var notice = document.createElement('p');
            notice.className = 'agwpai-lang-empty-notice';
            notice.textContent = 'Chat is not configured yet. The site administrator needs to add at least one language in the Suggestions admin panel.';
            $buttons.appendChild(notice);
            return;
        }

        langs.forEach(function (L) {
            // Defensive: skip entries without a code or i18n payload — they
            // can't lead anywhere meaningful and would just silently fail.
            if (!L || !L.code || !CFG.i18n || !CFG.i18n[L.code]) return;

            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'agwpai-lang-btn';
            btn.setAttribute('data-lang', L.code);

            if (L.flag) {
                var flag = document.createElement('span');
                flag.className = 'agwpai-flag';
                flag.setAttribute('aria-hidden', 'true');
                flag.textContent = L.flag;
                btn.appendChild(flag);
            }

            var label = document.createElement('span');
            label.className = 'agwpai-lang-label';
            label.textContent = L.label || L.code;
            btn.appendChild(label);

            btn.addEventListener('click', function () {
                if (!CFG.i18n[L.code]) return;
                try {
                    sessionStorage.setItem(STORAGE_KEY_LANG, L.code);
                } catch (e) {
                    // sessionStorage can throw in private-mode Safari — start
                    // the conversation anyway, just won't persist across reload.
                }
                startConversation(L.code);
            });

            $buttons.appendChild(btn);
        });
    }

    function startConversation(lang) {
        state.lang = lang;
        var i18n = CFG.i18n[lang] || {};

        $langPicker.hidden = true;
        $chat.hidden = false;
        if ($restart) {
            $restart.removeAttribute('hidden');
            // Force visibility — defends against stale cached CSS or third-party overrides.
            $restart.style.cssText =
                'position:absolute;right:12px;top:50%;transform:translateY(-50%);' +
                'width:38px;height:38px;display:flex;align-items:center;justify-content:center;' +
                'background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.4);' +
                'border-radius:50%;color:inherit;cursor:pointer;padding:0;z-index:5;';
            if (CFG.restart_label) {
                $restart.setAttribute('aria-label', CFG.restart_label);
                $restart.setAttribute('title', CFG.restart_label);
            }
        }

        $title.textContent = i18n.title || '';
        $input.setAttribute('placeholder', i18n.placeholder || '');

        if (i18n.welcome || i18n.welcome_audio) {
            // Welcome bubble — distinct visual format. If both text and audio are set,
            // they share one bubble. If only audio, the bubble shows just the audio
            // with a "Voice answer" label.
            var welcomeEl = addMessage('bot', i18n.welcome || '', {
                plain:        true,
                audioUrl:     i18n.welcome_audio || '',
                bubbleClass:  'welcome-message',
                voiceLabel:   false   // welcome doesn't get the "Voice answer" header
            });

            if (i18n.welcome_audio) {
                var audioEl = welcomeEl.querySelector('audio');
                if (audioEl) {
                    // Attempt autoplay. Browsers usually allow this after the user's
                    // language-button click (counts as a gesture). On hard reload with
                    // saved language, autoplay is often blocked — the play button is
                    // visible so the user can start it manually.
                    var p = audioEl.play();
                    if (p && typeof p.catch === 'function') {
                        p.catch(function () { /* autoplay blocked — control is visible */ });
                    }
                }
            }
        }

        renderSuggestions(i18n.suggestions || []);
        requestAnimationFrame(adjustViewportHeight);
    }

    function renderSuggestions(items) {
        $suggestions.innerHTML = '';
        if (!Array.isArray(items) || !items.length) {
            $suggestionsWrap.hidden = true;
            return;
        }
        $suggestionsWrap.hidden = false;
        if (CFG.suggestions_label) {
            $suggestionsLabel.textContent = CFG.suggestions_label;
        }

        items.forEach(function (item) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'agwpai-suggestion';

            var icon = document.createElement('span');
            icon.className = 'agwpai-suggestion-icon';
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = item.audio_url ? '🔊' : '?';

            var text = document.createElement('span');
            text.className = 'agwpai-suggestion-text';
            text.textContent = item.question || '';

            var arrow = document.createElement('span');
            arrow.className = 'agwpai-suggestion-arrow';
            arrow.setAttribute('aria-hidden', 'true');
            arrow.textContent = '›';

            btn.appendChild(icon);
            btn.appendChild(text);
            btn.appendChild(arrow);

            btn.addEventListener('click', function () { onSuggestion(item, btn); });
            $suggestions.appendChild(btn);
        });
    }

    function onSuggestion(item, btnEl) {
        addMessage('user', item.question);

        // Stack whatever media the admin attached: text → image → YouTube → audio.
        // If nothing at all, fall back to echoing the question.
        var hasAny = item.answer || item.audio_url || item.image_url || item.youtube_url;
        var bodyText = item.answer || (hasAny ? '' : item.question);

        var botEl = addMessage('bot', bodyText, {
            plain:         true,
            audioUrl:      item.audio_url || '',
            imageUrl:      item.image_url || '',
            imageUrlLarge: item.image_url_large || '',
            youtubeUrl:    item.youtube_url || '',
            bubbleClass:   item.audio_url ? 'voice-message' : '',
            voiceLabel:    !!item.audio_url
        });

        // Sub-questions: render a vertical stack of pill buttons under the bot's
        // answer bubble. Each pill, when tapped, fires its own answer (audio or
        // text) and removes itself from the stack.
        var children = (item.children && item.children.length) ? item.children : [];
        if (children.length && botEl) {
            var subRow = buildSubRow(children);
            botEl.appendChild(subRow);
        }

        // Remove the clicked main suggestion from the bottom list.
        if (btnEl && btnEl.parentNode) {
            btnEl.parentNode.removeChild(btnEl);
        }
        if ($suggestions.children.length === 0 && $suggestionsWrap) {
            $suggestionsWrap.hidden = true;
        }
        scrollToBottom();
    }

    function buildSubRow(children) {
        var row = document.createElement('div');
        row.className = 'agwpai-sub-row';

        children.forEach(function (child) {
            var pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'agwpai-sub-pill';

            var icon = document.createElement('span');
            icon.className = 'agwpai-sub-pill-icon';
            icon.setAttribute('aria-hidden', 'true');
            if (child.audio_url)        icon.textContent = '🔊';
            else if (child.youtube_url) icon.textContent = '▶';
            else if (child.image_url)   icon.textContent = '🖼';
            else                        icon.textContent = '💬';

            var text = document.createElement('span');
            text.className = 'agwpai-sub-pill-text';
            text.textContent = child.question || '';

            pill.appendChild(icon);
            pill.appendChild(text);

            pill.addEventListener('click', function () {
                onSubSuggestion(child, pill);
            });

            row.appendChild(pill);
        });

        return row;
    }

    function onSubSuggestion(child, pillEl) {
        addMessage('user', child.question);

        var hasAny   = child.answer || child.audio_url || child.image_url || child.youtube_url;
        var bodyText = child.answer || (hasAny ? '' : child.question);

        addMessage('bot', bodyText, {
            plain:         true,
            audioUrl:      child.audio_url || '',
            imageUrl:      child.image_url || '',
            imageUrlLarge: child.image_url_large || '',
            youtubeUrl:    child.youtube_url || '',
            bubbleClass:   child.audio_url ? 'voice-message' : '',
            voiceLabel:    !!child.audio_url
        });

        // Remove the clicked sub-pill from its row.
        if (pillEl && pillEl.parentNode) {
            var row = pillEl.parentNode;
            pillEl.parentNode.removeChild(pillEl);
            if (row.children.length === 0) {
                row.parentNode.removeChild(row);
            }
        }
        scrollToBottom();
    }

    // ─── YouTube URL → video ID ───────────────────────────────────────────
    // Accepts youtu.be/<id>, youtube.com/watch?v=<id>, youtube.com/embed/<id>,
    // youtube.com/shorts/<id>. Returns 11-char ID string or null.
    function extractYouTubeId(url) {
        if (typeof url !== 'string' || url === '') return null;
        var m;
        if ((m = url.match(/youtu\.be\/([A-Za-z0-9_-]{11})/)))             return m[1];
        if ((m = url.match(/[?&]v=([A-Za-z0-9_-]{11})/)))                  return m[1];
        if ((m = url.match(/\/embed\/([A-Za-z0-9_-]{11})/)))               return m[1];
        if ((m = url.match(/\/shorts\/([A-Za-z0-9_-]{11})/)))              return m[1];
        return null;
    }

    // ─── Custom voice player ──────────────────────────────────────────────
    // Builds a WhatsApp-style audio control: round play/pause button, slim
    // seekable progress bar, time display, replay icon on end. The underlying
    // <audio> element handles real playback; we just style around it.
    var PLAY_SVG   = '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
    var PAUSE_SVG  = '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>';
    var REPLAY_SVG = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"/><polyline points="3 4 3 10 9 10"/></svg>';

    function formatTime(sec) {
        if (!isFinite(sec) || sec < 0) return '0:00';
        var m = Math.floor(sec / 60);
        var s = Math.floor(sec % 60);
        return m + ':' + (s < 10 ? '0' : '') + s;
    }

    function buildVoicePlayer(url) {
        var player = document.createElement('div');
        player.className = 'agwpai-player';

        var audio = document.createElement('audio');
        audio.preload = 'metadata';
        audio.src = url;

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'agwpai-player-btn';
        btn.innerHTML = PLAY_SVG;
        btn.setAttribute('aria-label', 'Play');

        var track = document.createElement('div');
        track.className = 'agwpai-player-track';
        var bar = document.createElement('div');
        bar.className = 'agwpai-player-bar';
        var thumb = document.createElement('div');
        thumb.className = 'agwpai-player-thumb';
        track.appendChild(bar);
        track.appendChild(thumb);

        var time = document.createElement('div');
        time.className = 'agwpai-player-time';
        time.textContent = '0:00';

        player.appendChild(audio);
        player.appendChild(btn);
        player.appendChild(track);
        player.appendChild(time);

        function setIcon(state) {
            if (state === 'pause')  { btn.innerHTML = PAUSE_SVG;  btn.setAttribute('aria-label', 'Pause'); }
            else if (state === 'replay') { btn.innerHTML = REPLAY_SVG; btn.setAttribute('aria-label', 'Replay'); }
            else                    { btn.innerHTML = PLAY_SVG;   btn.setAttribute('aria-label', 'Play'); }
        }

        btn.addEventListener('click', function () {
            if (audio.ended) { audio.currentTime = 0; audio.play(); }
            else if (audio.paused) { audio.play(); }
            else { audio.pause(); }
        });

        audio.addEventListener('play',  function () { setIcon('pause'); });
        audio.addEventListener('pause', function () { setIcon(audio.ended ? 'replay' : 'play'); });
        audio.addEventListener('ended', function () {
            setIcon('replay');
            bar.style.width = '100%';
            thumb.style.left = '100%';
        });

        function updateProgress() {
            var dur = audio.duration || 0;
            var cur = audio.currentTime || 0;
            var ratio = dur ? (cur / dur) : 0;
            bar.style.width  = (ratio * 100) + '%';
            thumb.style.left = (ratio * 100) + '%';
            time.textContent = formatTime(cur) + (dur ? ' / ' + formatTime(dur) : '');
        }

        audio.addEventListener('loadedmetadata', updateProgress);
        audio.addEventListener('timeupdate', updateProgress);

        audio.addEventListener('error', function () {
            player.innerHTML = '';
            var err = document.createElement('div');
            err.className = 'agwpai-voice-error';
            err.textContent = CFG.audio_error_label || 'Audio could not be loaded.';
            player.appendChild(err);
        });

        // Seek by clicking on the track.
        function seekFromEvent(e) {
            var rect = track.getBoundingClientRect();
            var x = (e.touches ? e.touches[0].clientX : e.clientX);
            var ratio = (x - rect.left) / rect.width;
            ratio = Math.max(0, Math.min(1, ratio));
            if (audio.duration) { audio.currentTime = ratio * audio.duration; }
        }
        track.addEventListener('click', seekFromEvent);

        // Drag-to-seek.
        var dragging = false;
        track.addEventListener('mousedown', function (e) {
            dragging = true; seekFromEvent(e);
            e.preventDefault();
        });
        document.addEventListener('mousemove', function (e) {
            if (dragging) { seekFromEvent(e); }
        });
        document.addEventListener('mouseup', function () { dragging = false; });
        track.addEventListener('touchstart', function (e) { seekFromEvent(e); }, { passive: true });
        track.addEventListener('touchmove',  function (e) { seekFromEvent(e); }, { passive: true });

        return player;
    }

    function addMessage(role, html, opts) {
        opts = opts || {};
        var el = document.createElement('div');
        el.className = 'agwpai-message ' + (role === 'user' ? 'user' : 'bot');
        if (opts.bubbleClass) {
            el.className += ' ' + opts.bubbleClass;
        }

        // Inline fallback so the 80% width works even if a stale CSS cache is served.
        // Any media (audio, image, YouTube) gets the wider bubble.
        if (opts.audioUrl || opts.imageUrl || opts.youtubeUrl) {
            el.style.width    = '80%';
            el.style.maxWidth = '80%';
        }

        if (html) {
            // Use textContent for user input and plain-text bot messages (welcome, suggestions).
            // Only AI responses get innerHTML — those are already sanitized server-side via wp_kses.
            if (role === 'bot' && !opts.plain) {
                el.innerHTML = html;
            } else {
                el.textContent = html;
            }
        }

        // Image (renders before audio, after text).
        if (opts.imageUrl) {
var img = document.createElement('img');
            img.className = 'agwpai-image';
            // Prefer the WP-generated `large` variant on mobile — much smaller
            // payload than the original 4000px attachment.
            img.src = opts.imageUrlLarge || opts.imageUrl;
            img.loading = 'lazy';
            img.alt = CFG.image_label || 'Image';
            img.addEventListener('error', function () { img.style.display = 'none'; });
            el.appendChild(img);
        }

        // YouTube (renders after image, before audio). Skip if the URL isn't a
        // valid youtube.com / youtu.be link. The iframe is NOT loaded upfront —
        // we show a thumbnail with a play button and only swap in the real
        // iframe on click. Saves bandwidth and avoids the empty-black-rectangle
        // loading state.
        if (opts.youtubeUrl) {
            var ytId = extractYouTubeId(opts.youtubeUrl);
            if (ytId) {
        var ytWrap = document.createElement('div');
                ytWrap.className = 'agwpai-youtube';

                var thumb = document.createElement('button');
                thumb.type = 'button';
                thumb.className = 'agwpai-yt-thumb';
                thumb.setAttribute('aria-label', CFG.video_label || 'Play video');

                // hqdefault.jpg exists for any valid YouTube ID; if the video
                // was removed or made private, it falls back to a generic dark
                // background so the play button still looks intentional.
                var thumbUrl = 'https://img.youtube.com/vi/' + ytId + '/hqdefault.jpg';
                var probe = new Image();
                probe.onload = function () {
                    // YouTube sometimes serves a 120×90 placeholder for invalid IDs.
                    if (probe.naturalWidth > 120) {
                        thumb.style.backgroundImage = 'url(' + thumbUrl + ')';
                    } else {
                        thumb.classList.add('agwpai-yt-thumb-fallback');
                    }
                };
                probe.onerror = function () { thumb.classList.add('agwpai-yt-thumb-fallback'); };
                probe.src = thumbUrl;

                var playIcon = document.createElement('span');
                playIcon.className = 'agwpai-yt-play';
                playIcon.setAttribute('aria-hidden', 'true');
                playIcon.innerHTML = '<svg viewBox="0 0 68 48" width="48" height="34"><path d="M66.5 7.7c-.8-2.9-3.1-5.2-6-6C55.1.5 34 .5 34 .5S12.9.5 7.5 1.7c-2.9.8-5.2 3.1-6 6C.3 13.1.3 24 .3 24s0 10.9 1.2 16.3c.8 2.9 3.1 5.2 6 6C12.9 47.5 34 47.5 34 47.5s21.1 0 26.5-1.2c2.9-.8 5.2-3.1 6-6C67.7 34.9 67.7 24 67.7 24s0-10.9-1.2-16.3z" fill="#f00"/><path d="M27 34l18-10-18-10z" fill="#fff"/></svg>';
                thumb.appendChild(playIcon);

                thumb.addEventListener('click', function () {
                    var iframe = document.createElement('iframe');
                    iframe.src = 'https://www.youtube-nocookie.com/embed/' + ytId + '?autoplay=1';
                    iframe.title = CFG.video_label || 'Video';
                    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
                    iframe.setAttribute('allowfullscreen', '');
                    iframe.referrerPolicy = 'strict-origin-when-cross-origin';
                    ytWrap.innerHTML = '';
                    ytWrap.appendChild(iframe);
                });

                ytWrap.appendChild(thumb);
                el.appendChild(ytWrap);
            }
        }

        if (opts.audioUrl) {
var voiceWrap = document.createElement('div');
            voiceWrap.className = 'agwpai-voice';
            voiceWrap.style.display       = 'flex';
            voiceWrap.style.flexDirection = 'column';
            voiceWrap.style.gap           = '6px';
            voiceWrap.style.width         = '100%';

            // The "🔊 Voice answer" header is shown for suggestion-click answers but
            // suppressed on the welcome bubble (which already has its own welcome text).
            if (opts.voiceLabel) {
                var voiceLabel = document.createElement('div');
                voiceLabel.className = 'agwpai-voice-label';
                // Build via DOM (not innerHTML) so a malicious translation of
                // CFG.voice_answer_label can't smuggle markup into the page.
                var vIcon = document.createElement('span');
                vIcon.className = 'agwpai-voice-icon';
                vIcon.setAttribute('aria-hidden', 'true');
                vIcon.textContent = '🔊';
                voiceLabel.appendChild(vIcon);
                voiceLabel.appendChild(document.createTextNode(' ' + (CFG.voice_answer_label || 'Voice answer')));
                voiceWrap.appendChild(voiceLabel);
            }

            // Custom WhatsApp-style audio player — round play/pause button,
            // click-to-seek progress bar, replay icon when finished.
            voiceWrap.appendChild(buildVoicePlayer(opts.audioUrl));
            el.appendChild(voiceWrap);
        }

        $messages.appendChild(el);
        scrollToBottom();
        return el;
    }

    function addTyping() {
        var el = document.createElement('div');
        el.className = 'agwpai-message bot agwpai-typing-wrap';
        el.innerHTML = '<span class="agwpai-typing"><span></span><span></span><span></span></span>';
        $messages.appendChild(el);
        scrollToBottom();
        return el;
    }

    function scrollToBottom() {
        requestAnimationFrame(function () {
            $messages.scrollTop = $messages.scrollHeight;
        });
    }

    function bindForm() {
        $form.addEventListener('submit', function (e) {
            e.preventDefault();
            var text = ($input.value || '').trim();
            if (!text || state.sending) return;
            sendUserMessage(text);
        });
    }

    function sendUserMessage(text) {
        state.sending = true;
        addMessage('user', text);
        $input.value = '';
        $send.disabled = true;

        var typingEl = addTyping();

        var body = new URLSearchParams();
        body.append('action', 'agwpai_send_message');
        body.append('nonce', CFG.nonce);
        body.append('message', text);
        body.append('session_id', state.session || '');
        body.append('language', state.lang || '');

        fetch(CFG.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body.toString()
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            typingEl.remove();
            if (res && res.success && res.data) {
                if (res.data.session_id) {
                    state.session = res.data.session_id;
                    sessionStorage.setItem(STORAGE_KEY_SESSION, state.session);
                }
                addMessage('bot', res.data.message || '');
            } else {
                var msg = (res && res.data && res.data.message) || 'Error';
                addMessage('bot', msg);
            }
        })
        .catch(function () {
            typingEl.remove();
            addMessage('bot', CFG.rate_limited_text || 'Error');
        })
        .finally(function () {
            state.sending = false;
            $send.disabled = false;
        });
    }

    function bindRestart() {
        if (!$restart) { return; }
        $restart.addEventListener('click', function () {
            var confirmMsg = CFG.restart_confirm || 'Restart chat?';
            if (!window.confirm(confirmMsg)) { return; }
            restartConversation();
        });
    }

    function restartConversation() {
        // Clear per-session state.
        sessionStorage.removeItem(STORAGE_KEY_LANG);
        sessionStorage.removeItem(STORAGE_KEY_SESSION);
        state.lang    = null;
        state.session = '';
        state.sending = false;

        // Reset UI back to the language picker.
        $messages.innerHTML = '';
        $suggestions.innerHTML = '';
        if ($suggestionsWrap) { $suggestionsWrap.hidden = true; }
        $input.value = '';
        $send.disabled = false;
        $chat.hidden = true;
        if ($restart) {
            $restart.setAttribute('hidden', '');
            $restart.style.display = 'none';
        }
        $title.textContent = 'Chat';
        $langPicker.hidden = false;

        requestAnimationFrame(adjustViewportHeight);
    }

    // visualViewport API tracks the actual visible area when the on-screen
    // keyboard is open; we size the root accordingly so the header stays
    // visible and the input bar sits right above the keyboard.
    function bindViewportHandler() {
        adjustViewportHeight();
        window.addEventListener('resize', adjustViewportHeight);

        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', adjustViewportHeight);
            window.visualViewport.addEventListener('scroll', adjustViewportHeight);
        }

        $input.addEventListener('focus', function () {
            setTimeout(function () {
                scrollToBottom();
                adjustViewportHeight();
            }, 200);
        });
    }

    function adjustViewportHeight() {
        var h = window.visualViewport ? window.visualViewport.height : window.innerHeight;
        $root.style.height = h + 'px';
        var top = window.visualViewport ? window.visualViewport.offsetTop : 0;
        $root.style.transform = top ? 'translateY(' + top + 'px)' : '';
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
