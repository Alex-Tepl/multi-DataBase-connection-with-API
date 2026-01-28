<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleXMLElement;

class UserAndCategoryController extends Controller
{
    public function index()
    {

        $users1 = DB::connection('mysql')->table('users')->get();
        $categories = DB::connection('mysql')->table('categories')->get();
        $users2 = DB::connection('mariadb')->table('users')->get();


        return response()->json([
            'users' => $users1,
            'categories' => $categories,
            'users2' => $users2,
        ]);

        /*dd(response()->json([
            'users' => $users1,
            'categories' => $categories,
            'users2' => $users2,
        ]));*/


        /*
        dd($response->getData());

        //$res = $response->getData();

        $data = json_decode($res, true);

        dd($data);
// 2. Создаем корневой элемент XML
        $xml = new SimpleXMLElement('<root/>');

// 3. Рекурсивно добавляем данные из массива в XML
        function arrayToXml($data, $xml) {
            foreach ($data as $key => $value) {
                // Убираем спецсимволы из ключей, чтобы они были валидными тегами
                $key = preg_replace('/[^a-zA-Z0-9_]/', '', $key);

                if (is_array($value)) {
                    // Если значение - массив, создаем новый тег и рекурсивно добавляем его содержимое
                    $child = $xml->addChild($key);
                    arrayToXml($value, $child);
                } else {
                    // Иначе, добавляем как простой тег
                    $xml->addChild($key, htmlspecialchars((string)$value));
                }
            }
        }

        arrayToXml($data, $xml);

        echo $xml->asXML();
        */
    }
}
