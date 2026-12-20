import './bootstrap';
import $ from 'jquery';

window.$ = window.jQuery = $;

// DOMContentLoaded 相当(従来の `$(document).ready(function() {})` と同じ意味)
$(() => {
    // 画面共通の初期化処理
});
