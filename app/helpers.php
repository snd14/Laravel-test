<?php

if (!function_exists('viewWithLayout')) {
    function viewWithLayout($view, $data = [])
    {
        $content = view($view, $data)->render();
        return view('app', compact('content'));
    }
}