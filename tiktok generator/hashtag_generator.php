<?php 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = htmlspecialchars($_POST['description']);
    $language = htmlspecialchars($_POST['language']);
    $tone = htmlspecialchars($_POST['tone']);
    $keyword = htmlspecialchars($_POST['keyword']);

    $api_key = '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';

    $prompt = 'Generate Hashtag of that phrase: '.$description.' and keyword are '.$keyword.' only 10 tags in '.$language.' Language and in '.$tone.' tone';

    $params = array(
        'prompt' => $prompt,
        'temperature' => 0.7,
        'max_tokens' => 1000,
    );

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/v1/engines/gpt-3.5-turbo-instruct/completions');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key,
    ));

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
	
    $generated_text = $result['choices'][0]['text'];

  //  $hashtags = explode(' ', $generated_text);

    echo '<div class="form-response-inners" id="copyalltagsnow">';
    echo '<div style="width:100%;text-align: right;"><button id="copy-all-btn" data-clipboard-target="#copyalltagsnow" style="padding: 10px 12px; margin-bottom: 10px;"><img style="vertical-align: bottom;" src="copy_icon.png" width="20px;" /> Copy All</button></div>';
    echo $generated_text;
    echo '</div>';
}

?>