<?php
namespace NutsCMS;
defined('ABSPATH') || exit;
// UI mode: 'user' shows only everyday sections; 'dev' adds engineering sections.
// Stored per user; capabilities still apply — hiding never replaces permission checks.
function ui_mode() {
    $mode = get_user_meta(get_current_user_id(), 'nuts_ui_mode', true);
    return $mode === 'dev' ? 'dev' : 'user';
}
add_action('rest_api_init', function () {
    register_rest_route('nuts/v1', '/ui-mode', [
        'methods' => ['GET', 'POST'],
        'permission_callback' => function () { return current_user_can('edit_pages'); },
        'callback' => function ($request) {
            if ($request->get_method() === 'POST') {
                $mode = $request->get_param('mode');
                if (!in_array($mode, ['user', 'dev'], true)) {
                    return new \WP_Error('nuts_invalid_mode', 'Неизвестный режим интерфейса.', ['status' => 400]);
                }
                update_user_meta(get_current_user_id(), 'nuts_ui_mode', $mode);
            }
            return ['mode' => ui_mode()];
        },
    ]);
});
