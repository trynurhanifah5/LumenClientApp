<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = ['Accept: application/json'];
        //  Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse json response from request to be php object
        $response = json_decode($result, true);

        // return response()->json($response, 200);
        return view('posts/getRequestJson', ['results' => $response]);
    }
}