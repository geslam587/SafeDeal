# TODO: Chat-to-Ad Delete Conversation

1. Update `modules/chat_to_ad/index.php` to include a Delete button/form per conversation. (done)

2. Update `modules/chat_to_ad/actions.php` to add `delete_conversation` action. (done)
3. Use prepared statement for `DELETE FROM import_chats_staging WHERE conversation_id = ?`. (done)
4. Add permission gate using `hasActionPermission('add_ad')`. (done)
5. Smoke test delete flow.


