<?php

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/fake-partner', function (Request $request) {
    $mode = $request->mode;

    if (is_null($mode)) {
        return response()->json(null, Response::HTTP_BAD_REQUEST);
    } else if ($mode == "ok") {
        return response()->json([
            "result" => [
                "status" => "accepted",
                "token" => "abc-123-XYZ"
            ]
        ], Response::HTTP_OK);
    } else if ($mode == "dup") {
        return response()->json([
            "result" => [
                "status" => "duplicate",
            ]
        ], Response::HTTP_OK);
    } else if ($mode == "empty") {
        return response()->json(null, Response::HTTP_NO_CONTENT);
    } else {
        return response()->json(null, Response::HTTP_BAD_REQUEST);
    }
});
