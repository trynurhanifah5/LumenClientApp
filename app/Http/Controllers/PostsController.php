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
        $url = 'http://127.0.0.1:8000/posts';
        $headers = ['Accept: application/json'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $result = curl_exec($ch);
        curl_close($ch);

        $response = is_string($result) ? json_decode($result, true) : [];
        if (!is_array($response)) {
            $response = [];
        }

        return view('posts/getRequestJson', ['results' => $response]);
    }

    /**
     * Make request to the Web Service JSON with Post Request.
     *
     * @return view(HTML)
     */
    public function postRequestJson(Request $request)
    {
        $url = 'http://127.0.0.1:8000/posts';
        $headers = ['Accept: application/json', 'Content-Type: application/json'];
        $data = [
            "title" => "Ini adalah Title",
            "content" => "Ini adalah Content",
            "status" => "published",
            "user_id" => "1",
        ];

        $dataJSON = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $result = curl_exec($ch);
        curl_close($ch);

        $response = is_string($result) ? json_decode($result, true) : [];
        if (!is_array($response)) {
            $response = [];
        }

        return view('posts/postRequestJson', ['result' => $response]);
    }

    /**
     * Make request to the Web Service XML.
     *
     * @return view(HTML)
     */
    public function getRequestXml(Request $request)
    {
        $url = 'http://127.0.0.1:8000/posts';
        $headers = ['Accept: application/xml'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $result = curl_exec($ch);
        curl_close($ch);

        $response = [];

        if (is_string($result) && $result !== '') {
            libxml_use_internal_errors(true);
            $parsedXml = simplexml_load_string($result, \SimpleXMLElement::class);
            libxml_clear_errors();

            if ($parsedXml instanceof \SimpleXMLElement) {
                foreach ($parsedXml->children() as $item) {
                    $response[] = [
                        'id' => (string) ($item->id ?? ''),
                        'user_id' => (string) ($item->user_id ?? ''),
                        'title' => (string) ($item->title ?? ''),
                        'content' => (string) ($item->content ?? ''),
                        'status' => (string) ($item->status ?? ''),
                        'created_at' => (string) ($item->created_at ?? ''),
                        'updated_at' => (string) ($item->updated_at ?? ''),
                    ];
                }
            }
        }

        return view('posts/getRequestXml', ['results' => $response]);
    }
}