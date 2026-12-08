# TODO: Unified Chat Stream (chat_to_ad)

## Step 1: Implement helper
- [x] Add `parseChatAndMediaUnifiedStream()` to `modules/chat_to_ad/admin_review_fs.php`.
- [x] Parse `{chat_id}.txt` using WhatsApp-style lines: `[DD/MM/YYYY, HH:MM:SS] Sender: Message`.
- [x] Scan media directory once using `scandir`.
- [x] Extract media timestamps from filenames when possible; fallback to `filemtime`.
- [x] Merge into a unified array and sort chronologically.

## Step 2: Render unified cards
- [x] In the preview mode, call the helper and iterate the unified array.
- [x] Render text cards (sender + message) and media cards (<img>/<video>) based on type.

## Step 3: Basic validation
- [ ] Load the page in browser for a known `chat_id` and verify ordering + rendering.
- [ ] Verify images/videos render correctly and timestamp ordering looks right
- [ ] Confirm graceful behavior when txt missing or media missing.

