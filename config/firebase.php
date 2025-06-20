<?php
// Use Firebase Web SDK instead of local files
$firebase_config = [
    'apiKey' => "AIzaSyAoMzIZL1o3JQorvSzc22oQIpVaIy693sQ", // Updated with your actual API key
    'authDomain' => "catoperation-c566f.firebaseapp.com", 
    'databaseURL' => "https://catoperation-c566f-default-rtdb.asia-southeast1.firebasedatabase.app/",
    'projectId' => "catoperation-c566f"
];

// You'll need to use Firebase REST API instead of local file operations
class FirebaseWeb {
    private $baseURL;
    
    public function __construct($databaseURL) {
        $this->baseURL = rtrim($databaseURL, '/');
    }
    
    public function get($path) {
        $url = $this->baseURL . '/' . $path . '.json';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }
    
    public function set($path, $data) {
        $url = $this->baseURL . '/' . $path . '.json';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }
    
    public function push($path, $data) {
        $url = $this->baseURL . '/' . $path . '.json';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }
    
    public function delete($path) {
        $url = $this->baseURL . '/' . $path . '.json';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }
}

$firebase = new FirebaseWeb($firebase_config['databaseURL']);
?>