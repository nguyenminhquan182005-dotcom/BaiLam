<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Hiển thị thống kê LearnPress tại Dashboard và dùng Shortcode.
 * Version: 1.0
 * Author: Nguyễn Quân
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Hàm lấy dữ liệu từ Database
function lp_get_stats_data() {
    global $wpdb;
    $total_courses = wp_count_posts('lp_course')->publish;
    $total_students = $wpdb->get_var("SELECT COUNT(DISTINCT user_id) FROM {$wpdb->prefix}learnpress_user_items");
    $completed_courses = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}learnpress_user_items WHERE status = 'completed'");

    return [
        'courses'   => $total_courses ? $total_courses : 0,
        'students'  => $total_students ? $total_students : 0,
        'completed' => $completed_courses ? $completed_courses : 0
    ];
}

// 2. Tạo Dashboard Widget
add_action('wp_dashboard_setup', 'lp_register_stats_widget');
function lp_register_stats_widget() {
    wp_add_dashboard_widget('lp_stats_widget', 'Thống kê LearnPress - Nguyễn Quân', 'lp_display_dashboard_stats');
}

function lp_display_dashboard_stats() {
    $stats = lp_get_stats_data();
    echo '<div style="font-size: 14px; line-height: 2;">';
    echo '📊 <strong>Tổng số khóa học:</strong> ' . $stats['courses'] . '<br>';
    echo '👥 <strong>Tổng số học viên:</strong> ' . $stats['students'] . '<br>';
    echo '✅ <strong>Khóa học hoàn thành:</strong> ' . $stats['completed'];
    echo '</div>';
}

// 3. Tạo Shortcode [lp_total_stats]
add_shortcode('lp_total_stats', 'lp_stats_shortcode');
function lp_stats_shortcode() {
    $stats = lp_get_stats_data();
    $out = '<div style="border: 2px solid #0073aa; padding: 20px; border-radius: 10px; background: #f0f6fb; max-width: 300px;">';
    $out .= '<h4 style="margin-top:0;">Thống kê hệ thống</h4>';
    $out .= 'Khóa học: <strong>' . $stats['courses'] . '</strong><br>';
    $out .= 'Học viên: <strong>' . $stats['students'] . '</strong><br>';
    $out .= 'Hoàn thành: <strong>' . $stats['completed'] . '</strong>';
    $out .= '</div>';
    return $out;
}