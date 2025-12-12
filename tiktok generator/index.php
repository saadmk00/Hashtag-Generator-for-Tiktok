<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="assets/css/theme.css">
	 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <title>tiktokhashtaggenerators</title>
  </head>
  <body>
    <div class="navbar-wrapper">
        <div class="container-sm">
            <div class="navbar-inner">
                <nav class="navbar navbar-expand-lg">
                    <div class="container-fluid">
                      <a class="navbar-brand" href="#"><img src="assets/images/icon.png"></a>
                      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                      </button>
                      <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                          <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Hashtag Generator</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="#">Trending Hashtag</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="#">Blogs</a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </nav>

            </div><!-- /.navbar-inner -->
        </div><!-- /.container-lg -->
    </div><!-- /.navbar-wrapper -->
    <div class="banner-sec-wrapper section-space">
        <div class="container-sm">
            <div class="banner-sec-inner">
                <div class="banner-top">
                    <small>New : Our AI integration just landed</small>
                    <i class="icon-arrow-right2"></i>
                </div><!-- /.banner-top -->
                <div class="banner-heading">
                    <h1>tiktok hashing generator</h1>
                    <p>Lorem ipsum dolor sit.Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet consectetur, adipisicing elit. Commodi voluptatibus, aliquid quidem eius illo numquam assumenda laborum eum id nostrum.</p>
                </div><!-- /.banner-heading -->
                <div class="banner-bottom">
                    <form id="custom-form" action="hashtag_generator.php" method="POST">
                              <div class="mb-3">
                              <!--  <label for="exampleFormControlTextarea1" >Tiktok Video Caption*</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>-->
								<label for="description" class="form-label">Tiktok Video Caption*</label>
                                <textarea id="description" class="form-control" name="description"  maxlength="200" required></textarea>
                              </div>
                              <div class="mb-3">								
							   <label for="keyword" class="form-label">Keyword (Optional)</label>
                               <input type="text" class="form-control" id="keyword" name="keyword" style="width: 100%;" maxlength="200">
                              </div>
                              <div class="mb-3">
								
        <label for="language" class="form-label">Language*</label>
        <select id="language" name="language" class="form-select" style="width: 100%;" required>
            <option value="english">English</option>
			<option value="Afrikaans">Afrikaans</option>
			<option value="Albanian">Albanian</option>
			<option value="Arabic">Arabic</option>
			<option value="Armenian">Armenian</option>
			<option value="Basque">Basque</option>
			<option value="Bengali">Bengali</option>
			<option value="Bulgarian">Bulgarian</option>
			<option value="Catalan">Catalan</option>
			<option value="Cambodian">Cambodian</option>
			<option value="Chinese (Mandarin)">Chinese (Mandarin)</option>
			<option value="Croatian">Croatian</option>
			<option value="Czech">Czech</option>
			<option value="Danish">Danish</option>
			<option value="Dutch">Dutch</option>
			<option value="Estonian">Estonian</option>
			<option value="Fiji">Fiji</option>
			<option value="Finnish">Finnish</option>
			<option value="French">French</option>
			<option value="Georgian">Georgian</option>
			<option value="German">German</option>
			<option value="Greek">Greek</option>
			<option value="Gujarati">Gujarati</option>
			<option value="Hebrew">Hebrew</option>
			<option value="Hindi">Hindi</option>
			<option value="Hungarian">Hungarian</option>
			<option value="Icelandic">Icelandic</option>
			<option value="Indonesian">Indonesian</option>
			<option value="Irish">Irish</option>
			<option value="Italian">Italian</option>
			<option value="Japanese">Japanese</option>
			<option value="Javanese">Javanese</option>
			<option value="Korean">Korean</option>
			<option value="Latin">Latin</option>
			<option value="Latvian">Latvian</option>
			<option value="Lithuanian">Lithuanian</option>
			<option value="Macedonian">Macedonian</option>
			<option value="Malay">Malay</option>
			<option value="Malayalam">Malayalam</option>
			<option value="Maltese">Maltese</option>
			<option value="Maori">Maori</option>
			<option value="Marathi">Marathi</option>
			<option value="Mongolian">Mongolian</option>
			<option value="Nepali">Nepali</option>
			<option value="Norwegian">Norwegian</option>
			<option value="Persian">Persian</option>
			<option value="Polish">Polish</option>
			<option value="Portuguese">Portuguese</option>
			<option value="Punjabi">Punjabi</option>
			<option value="Quechua">Quechua</option>
			<option value="Romanian">Romanian</option>
			<option value="Russian">Russian</option>
			<option value="Samoan">Samoan</option>
			<option value="Serbian">Serbian</option>
			<option value="Slovak">Slovak</option>
			<option value="Slovenian">Slovenian</option>
			<option value="Spanish">Spanish</option>
			<option value="Swahili">Swahili</option>
			<option value="Swedish ">Swedish </option>
			<option value="Tamil">Tamil</option>
			<option value="Tatar">Tatar</option>
			<option value="Telugu">Telugu</option>
			<option value="Thai">Thai</option>
			<option value="Tibetan">Tibetan</option>
			<option value="Tonga">Tonga</option>
			<option value="Turkish">Turkish</option>
			<option value="Ukrainian">Ukrainian</option>
			<option value="Urdu">Urdu</option>
			<option value="Uzbek">Uzbek</option>
			<option value="Vietnamese">Vietnamese</option>
			<option value="Welsh">Welsh</option>
			<option value="Xhosa">Xhosa</option>
            <!-- Add more language options as needed -->
        </select>								  
                              </div>
        <div class="mb-3"> 
		<label for="tone" class="form-label">Tone (Optional)</label>
        <select id="tone" name="tone" class="form-select" style="width: 100%;">
            <option value="formal">Formal</option>
            <option value="casual">Casual</option>
			<option value="funny">Funny</option>
            <!-- Add more tone options as needed -->
        </select>
        </div>
		  <style>
    .gif-img {
      position: relative;
		top: 18px;
		right: 0;
		width: 6%;
      height: 15%;
      pointer-events: none;
	  display:none;
    }
	.form-response-inners {
    background-color: #eee;
    padding: 20px;
    margin: 20px 0px;
}
  </style>	
	  <div class="form-btn">
		<button type="submit" class="btn btn-primary">Generate Hashtags</button> <img id="gif12" src="assets/images/Rolling-1s-80px-1.gif" alt="Submit" class="gif-img">
	  </div>
                    </form>
 <div id="form-response"></div>	

<script>
       
			
            jQuery('#custom-form').submit(function (e) {
				alert('form submitted');
                e.preventDefault();

                document.getElementById('gif12').style.display = 'inline-block';

                // Collect form data
                var formData = {
                    'description': $('#description').val(),
                    'language': $('#language').val(),
                    'tone': $('#tone').val(),
                    'keyword': $('#keyword').val()
                };

                // Ajax request
                jQuery.ajax({
                    type: 'POST',
                    url: 'hashtag_generator.php',
                    data: formData,
                    success: function (response) {
                        jQuery('#form-response').html(response);
                        document.getElementById('gif12').style.display = 'none';
                    }
                });
            });
      

        function limitWords(element, limit) {
            element.addEventListener('input', function () {
                let words = this.value.split(/\s+/).length;
                if (words > limit) {
                    let trimmed = this.value.split(/\s+/, limit).join(' ');
                    this.value = trimmed;
                }
            });
        }

        // Set word limit for description textarea
        limitWords(document.getElementById('description'), 200);
        limitWords(document.getElementById('keyword'), 200);
    </script>

    <!-- Include Clipboard.js library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var clipboard = new ClipboardJS('#copy-all-btn');
            clipboard.on('success', function (e) {
                e.clearSelection();
                alert('Copied all hashtags!');
            });
        });
    </script> 
					
                </div><!-- /.banner-bottom -->
            </div><!-- /.banner-sec-inner -->
        </div>
    </div><!-- /.banner-sec-wrapper -->
    <div class="tiktok-generator-wrapper section-space">
        <div class="container">
            <div class="tiktok-generator-inner section-space">
                <div class="row">
                    <div class="col-md-4 remove">
                        <div class="tiktok-feature-col">
                          <figure class="mb-0">
                            <img src="assets/images/1.png">
                        </figure>
                        </div>
                    </div><!-- /.col-md-4 -->
                    <div class="col-md-4">
                        <div class="tiktok-feature-col border-start">
                            <h2 class="tiktok-title">What is a TikTok Hashtag Generator?</h2>
                            <p class="tiktok-description">It can be tough and take a lot of time to find the right hashtags for your TikTok videos. But TikTok Hashtag Generator does this work within a second and also does it very effectively. For this reason, the Free TikTok Hashtag Generator is really beneficial to you. The process becomes easier with this tool. You can get trending and popular hashtags with the help of this technology. Its simple layout makes it easy to use for all users. You can stop doing manual hashtag research after knowing this. It only takes a short passage of time to get a list of useful hashtags. This will help you reach more people on TikTok and get them engaged with you. This tool not only saves you time but also makes the video more visible on TikTok.</p>

                        </div><!-- /.tiktok-gen-med -->
                    </div><!-- /.col-md-4 -->
                    <div class="col-md-4">
                        <div class="tiktok-feature-col border-start">
                            <h2 class="tiktok-title">What's important in it:</h2>
                            <span>This Hashtag generator tool gives us new and trending hashtags that are popular on TikTok.</span>
                            <div class="tiktok-gen-points tiktok-description">
                                <ul>
                                    <li>It provides us with generated hashtags based on keywords that users have given us related to the content.</li>
                                    <li>This tool's interface is very straightforward and easy to use, so we can create hashtags quickly and easily for our videos.</li>
                                    <li>The suggestion of the best trending hashtags will increase our likes, comments, shares, and follows</li>
                                </ul>
                            </div><!-- /.tiktok-gen-points -->
                            <a href="#home" class="tiktok-gen-last-icon"><i class="icon-arrow-right2"></i></a>

                        </div><!-- /.tiktok-gen-last -->
                    </div><!-- /.col-md-4 -->
                </div>
            </div><!-- /.tiktok-generator-inner -->
        </div>
    </div><!-- /.tiktok-generator-wrapper -->
    <div class="generator-tool-wrapper section-space" id="home">
      <div class="container">
        <div class="generator-tool-inner">
          <div class="row">
            <div class="col-md-6">
              <div class="generator-tool-title">
                <h2>Steps to Use the TikTok Hashtag Generator Tool</h2>
                <div class="generator-tool-description">
                  <h3>Open the Hashtag Generator:</h3>
                  <p>Go to a TikTok hashtag generator tool.</p>
                  <h3>Enter Your Caption:</h3>
                  <p>This tool require a command massage for generating hashtags. You will type in or paste your video's caption into the tool.</p>
                  <h3>Get Suggestions:</h3>
                  <p>Now, click a button to generate the hashtags. And experience this tool's brilliance.The tool will show you a list of popular hashtags related to your caption.
                    </p>
                  <h3>Add Hashtags to Your Video:</h3>
                  <p>You can easily copy the suggested hashtags from the tool. You will add these hashtags in your video's description on TikTok.</p>
                  <p>By using these suggested hashtags, you are more likely to reach a large audience and make your video viral. Also, with the help of this tool, you can get more followers. This tool is fast, easy, and a great way to boost your presence on TikTok.</p>
                </div><!-- /.generator-tool-description -->
              </div><!-- /.generator-tool-title -->
            </div><!-- /.col-md-6 -->
            <div class="col-md-6">
              <figure class="mb-0">
                <img src="assets/images/2.png">
              </figure>
            </div><!-- /.col-md-6 -->
          </div>
          <div class="generator-tool-bottom">
            <div class="generator-ratings">
              <h4>Google</h4>
              <div class="gen-rating-icon">
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
              </div>
              <div class="gen-rating-desc">
                <span>Rating: <strong>4.8/5 | 1,237</strong> reviews</span>
              </div>
            </div><!-- /.generator-ratings -->
            <div class="generator-ratings">
              <h4><span>host</span>advice</h4>
              <div class="gen-rating-icon">
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
              </div>
              <div class="gen-rating-desc">
                <span>Rating: <strong>4.5/5 | 2,416</strong> reviews</span>
              </div>
            </div><!-- /.generator-ratings -->
            <div class="generator-ratings">
              <h4>Google</h4>
              <div class="gen-rating-icon">
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
              </div>
              <div class="gen-rating-desc">
                <span>Rating: <strong>4.8/5 | 1,237</strong> reviews</span>
              </div>
            </div><!-- /.generator-ratings -->
            <div class="generator-ratings">
              <h4><span>host</span>advice</h4>
              <div class="gen-rating-icon">
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
              </div>
              <div class="gen-rating-desc">
                <span>Rating: <strong>4.5/5 | 2,416</strong> reviews</span>
              </div>
            </div><!-- /.generator-ratings -->
            <div class="generator-ratings">
              <h4>Google</h4>
              <div class="gen-rating-icon">
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
                <i class=" icon-star-full"></i>
              </div>
              <div class="gen-rating-desc">
                <span>Rating: <strong>4.8/5 | 1,237</strong> reviews</span>
              </div>
            </div><!-- /.generator-ratings -->
          </div><!-- /.generator-tool-bottom -->
        </div><!-- /.generator-tool-inner -->
      </div>
    </div><!-- /.generator-tool-wrapper -->
    <div class="features-wrapper section-space">
      <div class="container">
        <div class="features-inner section-space">
          <div class="features-heading">
            <h2>Features of Our TikTok Tag Generator</h2>
          </div><!-- /.features-heading -->
          <div class="features-body">
            <div class="row">
              <div class="col-md-4">
                <ul>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Free to use</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Lightning-fast hashtag generation</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Multilingual Hashtags</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>No Sign-up Required</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>User-friendly interface</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Accessible from any device</span>
                  </li>
                </ul>
              </div><!-- /.col-md-4 -->
              <div class="col-md-4">
                <figure class="mb-0">
                  <img src="assets/images/1.png">
                </figure>
              </div><!-- /.col-md-4 -->
              <div class="col-md-4">
                <ul>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Instant hashtag suggestions</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Customizable hashtag categories</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Trending hashtag updates</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>AI-powered hashtag recommendations</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Unlimited hashtag combinations</span>
                  </li>
                  <li>
                    <i class="icon-checkmark"></i>
                    <span>Easy copy and paste
                    </span>
                  </li>
                </ul>
              </div><!-- /.col-md-4 -->
            </div>
          </div><!-- /.features-body -->
        </div><!-- /.features-inner -->
      </div>
    </div><!-- /.features-wrapper -->
    <div class="hashtag-wrapper section-space">
      <div class="container">
        <div class="hashtag-inner">
          <div class="hashtag-top">
            <h2>How to Use a Tool to generate TikTok Hashtags?</h2>
            <p>Want to make yourself more visible on TikTok? It can be very helpful to use a TikTok hashtag generation tool. It can be hard to find hashtags that are trending and popular, but this tool makes it easy. This will help your videos go viral on TikTok. It’s made for both new and experienced users. Everyone can easily understand it. It will give you famous hashtags automatically to make your video more visible.  It quickly finds the best hashtags to increase your reach. There is no requirement to be an experienced TikTok creator to use this tool. This is user friendly.</p>
            <h3>Here's how it works and why it's great:</h3>
          </div><!-- /.hashtag-top -->
          <div class="hashtag-body section-space">
            <div class="row">
              <div class="col-md-3">
                <i class="icon-pinterest"></i>
                <h3>Check Your Caption</h3>
                <p>When you upload a video on TikTok, you must write a short caption. The hashtag generator looks at this caption and understands the video’s topic.</p>
              </div><!-- /.col-md-3 -->
              <div class="col-md-3">
                <i class="icon-pinterest"></i>
                <h3>Suggest Trending Hashtags</h3>
                <p>These hashtags based on the analysis, the tool suggests popular and trending hashtags related to your video. These hashtags have a great search volume on TikTOk research. Hashtags are like keywords. These words help people find your video when they search or TikTok.</p>
              </div><!-- /.col-md-3 -->
              <div class="col-md-3">
                <i class="icon-pinterest"></i>
                <h3>Quick and Simple</h3>
                <p>It’s an easy and quick process. You can get a list of the best hashtags to use in TikTok videos. Using these hashtags will really help your TikTok popularity.</p>
              </div><!-- /.col-md-3 -->
              <div class="col-md-3">
                <i class="icon-pinterest"></i>
                <h3>Make your video more visible:</h3>
                <p>If you use the right hashtags, more people can see your video, and it might get a lot of views and likes.</p>
              </div><!-- /.col-md-3 -->
            </div><!-- /.row -->
          </div><!-- /.hashtag-body -->
        </div><!-- /.hashtag-inner -->
      </div>
    </div><!-- /.hashtag-wrapper -->
    <div class="tips-and-tricks-wrapper">
      <div class="container">
        <div class="tips-and-tricks-inner">
          <div class="row">
              <div class="col-md-6">
                <h2>Tips and Tricks for Best Hashtags Use</h2>
                <p>While TikTok hashtag generators make the process of hashtag selection easy, why not discuss a few best practices that you would like to keep in mind to make sure your hashtags are as effective as possible:</p>
                <div class="accordian-wrapper">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                          Relevence is Key
                        </button>
                      </h2>
                      <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                         <p>Always make sure that your hashtags are directly relevant to the content of your video. If you keep using irrelevant hashtags in your video, you may attract the wrong audience or, worse, lead to your content being considered as spam.</p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                          Use 4-5 Relevent Keywords
                        </button>
                      </h2>
                      <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>You have to understand that it is important to find the right balance with hashtags on TikTok. Your videos perform best when you use only four to five hashtags, usually placed at the end of your caption or in the comments.
  
                            Even though you have plenty of space with over 2,000 characters for your TikTok caption, try not to overload it with hashtags. Using too many hashtags can mark your post as spam and make it harder for people using screen readers to access.</p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                          Stay Current
                        </button>
                      </h2>
                      <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>To stay on top of trends, be sure to regularly check for daily trending hashtags TikTok that relate to your niche. Inserting these hashtags in your content when relevant can show that you are very well aware of the current trends and can enhance the discoverability of your videos.</p>
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        Combining Hashtags
                      </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        <p>On TikTok, it is important to add specific keywords that describe your video along with the ones that lots of people are already searching for. This way, your video can reach the right people who will enjoy watching it.
  
                          Adding a few of the hashtags that are currently popular along with the ones that fit your video well is a good idea. You can easily find out the popular hashtags for TikTok and how many people have seen them. Just type something you are interested in into the search bar, then click on "hashtags" to see what's trending.
                          
                          By following these tips and using the best TikTok hashtags generator, you will be ready to explore TikTok's changing world and make the most of your videos.</p>
                    </div>
                  </div>
                </div>
                  </div>
                </div><!-- /.accordian-wrapper -->
              </div><!-- /.col-md-6 -->
              <div class="col-md-6">
                <figure>
                  <img src="assets/images/3.webp">
                </figure>
              </div><!-- /.col-md-6 -->
          </div><!-- /.row -->
        </div><!-- /.tips-and-tricks-inner -->
      </div><!-- /.container -->
    </div><!-- /.tips-and-tricks-wrapper -->
    <div class="blogs-wrapper section-space">
      <div class="container">
        <div class="blogs-inner">
          <div class="row">
            <div class="col-md-5">
              <div class="blog-left">
                <h2>Find Useful Tips In Our Blog Posts</h2>
                <p>Ready to take your TikTok game to the next level? Read our blogs now and explore the Latest Trends and Tips in TikTok Hashtags.</p>
                <button type="button" class="btn btn-primary">View all blogs</button>
              </div><!-- /.col-left -->
            </div><!-- /.col-md-5 -->
            <div class="col-md-7">
              <div class="blog-right">
                <div class="row">
                  <div class="col-md-6">
                    <div class="blog-right-img">
                      <img src="assets/images/5.jpg">
                    </div>
                  </div><!-- /.col-md-6 -->
                  <div class="col-md-6">
                    <div class="blog-right-cont">
                      <div class="blog-right-btn">
                        <a href="#">Blogs</a>
                      </div>
                      <a href="#"><h3>How to Unfollow on TikTok? A Basic TikTok Guide </h3></a>
                      <p>Introduction:  TikTok is a very popular and creative platform for discovering entertaining..</p>
                      <span>June 12, 2024</span>
                    </div>
                  </div><!-- /.col-md-6 -->
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="blog-right-img">
                      <img src="assets/images/4.PNG">
                    </div>
                  </div><!-- /.col-md-6 -->
                  <div class="col-md-6">
                    <div class="blog-right-cont">
                      <div class="blog-right-btn">
                        <a href="#">Blogs</a>
                      </div>
                      <a href="#"><h3>How to Unfollow on TikTok? A Basic TikTok Guide </h3></a>
                      <p>Introduction:  TikTok is a very popular and creative platform for discovering entertaining..</p>
                      <span>June 12, 2024</span>
                    </div>
                  </div><!-- /.col-md-6 -->
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="blog-right-img">
                      <img src="assets/images/7.PNG">
                    </div>
                  </div><!-- /.col-md-6 -->
                  <div class="col-md-6">
                    <div class="blog-right-cont">
                      <div class="blog-right-btn">
                        <a href="#">Blogs</a>
                      </div>
                      <a href="#"><h3>How to Unfollow on TikTok? A Basic TikTok Guide </h3></a>
                      <p>Introduction:  TikTok is a very popular and creative platform for discovering entertaining..</p>
                      <span>June 12, 2024</span>
                    </div>
                  </div><!-- /.col-md-6 -->
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="blog-right-img">
                      <img src="assets/images/6.webp">
                    </div>
                  </div><!-- /.col-md-6 -->
                  <div class="col-md-6">
                    <div class="blog-right-cont">
                      <div class="blog-right-btn">
                        <a href="#">Blogs</a>
                      </div>
                      <a href="#"><h3>How to Unfollow on TikTok? A Basic TikTok Guide </h3></a>
                      <p>Introduction:  TikTok is a very popular and creative platform for discovering entertaining..</p>
                      <span>June 12, 2024</span>
                    </div>
                  </div><!-- /.col-md-6 -->
                </div>
              </div><!-- /.blog-right -->
            </div><!-- /.col-md-7-->
          </div>
        </div><!-- /.blogs-inner -->
      </div>
    </div><!-- /.blogs-wrapper -->
    <div class="swiper-wrapper section-space">
      <div class="container">
        <div class="swiper-inner">
          <div class="container-sm">
            <div class="swiper-body">
                                          <!-- Slider main container -->
                            <div class="swiper">
                              <!-- Additional required wrapper -->
                              <div class="swiper-wrapper">
                                <!-- Slides -->
                                <div class="swiper-slide">
                                    <div class="testimonial-inner">
                                        <p>OMG! My video got viral after i used hashtags from this tool</p>
                                        <figure>
                                          <img src="assets/images/8.jpg">
                                          <figcaption>
                                            <strong>Laura</strong>
                                          </figcaption>
                                        </figure>
                                     
                                    </div><!-- /.testimonial-inner -->
                                  
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-inner">
                                        <p>"Best tiktok hashtag generating tool on the internet"</p>
                                        <figure>
                                          <img src="assets/images/9.jpg">
                                          <figcaption>
                                            <strong>Michel</strong>
                                          </figcaption>
                                        </figure>
                                    </div><!-- /.testimonial-inner -->
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-inner">
                                        <p>came upon this tool a month ago,has been using it since simply the best tool to generate hashtags</p>
                                        <figure>
                                          <img src="assets/images/10.jpeg">
                                          <figcaption>
                                            <strong>Devin</strong>
                                          </figcaption>
                                        </figure>
                                    </div><!-- /.testimonial-inner -->
                                </div>
                              </div>
                              <!-- If we need pagination -->
                              <div class="swiper-pagination"></div>
                              <!-- If we need navigation buttons -->
                              <div class="swiper-button-prev"></div>
                              <div class="swiper-button-next"></div>
                            </div>
            </div><!-- /.swiper-body -->
          </div>
        </div><!-- /.swiper-inner -->
      </div>
    </div><!-- /.swiper-wrapper -->
    <div class="footer-wrapper">
      <div class="container">
        <div class="footer-inner">
          <div class="row">
            <div class="col-md-3">
              <div class="footer-left footer-col">
                <strong>follow us</strong>
                <div class="footer-icons">
                  <i class="icon-pinterest"></i>
                  <i class="icon-quora1"></i>
                </div>
              </div>

            </div>
            <div class="col-md-6">
              <div class="footer-med footer-col">
                <strong>subscribe our newsletter</strong>
                <form>
                  <div class="mb-3">
                      <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="Your email address">
              </div>
              <div class="footer-btn">
                    <button type="button" class="btn btn-primary">Subscribe</button>
              </div>
                </form>
              </div>
            </div>
            <div class="col-md-3">
              <div class="footer-last footer-col">
                <strong>quick links</strong>
                <small>contact us</small>
              </div>
            </div>
          </div>
        </div><!-- /.footer-inner -->
      </div><!-- /.container -->
      <div class="footer-bottom-strip-wrapper">
        <div class="container">
          <div class="footer-bottom-strip-inner">
            <img src="assets/images/icon.png">
            <p>Copyright &copy; 2024 Nifty Code. All rights reserved.</p>
          </div><!-- /.footer-bottom-strip-inner -->
        </div><!-- /.container -->
      </div><!-- /.footer-bottom-strip-wrapper -->
    </div><!-- /.footer-wrapper -->
   
    <script src="assets/js/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/theme.js"></script>
  </body>
</html>