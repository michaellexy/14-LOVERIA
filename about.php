<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
margin: 0;
padding: 0;
box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
  background: #fff;
}

.about {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 50px;
}

.about-text {
  flex: 1;
  min-width: 300px;
  padding-right: 40px;
  margin-left: 120px;
  font-family: serif;
  
}

.about-text h2 {
  color: hotpink;
  font-size: 24px;
  margin-bottom: 10px;
  font-family: serif;
}

.about-text h1 {
  font-size: 32px;
  font-weight: bold;
  margin-bottom: 20px;
  font-family: serif;
}

.about-text p {
  font-size: 16px;
  line-height: 1.6;
  color: #333;
  font-family: serif;
}

.about-image {
  flex: 1;
  position: relative;
  text-align: center;
  min-width: 300px;
}

.about-image .circle {
  width: 500px;
  height: 500px;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: -1;
}

.about-image img {
  max-width: 500px;
  position: relative;
  z-index: 1;
  margin-right: 60px;
}


.ero {
  background: url('pexels.jpg') no-repeat center top ;
  background-size: cover;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}


.logo{
    width: 100px;
    height: 100px;
}

.overlay {
  
  padding: 40px;
  border-radius: 10px;
  text-align: center;
}

.overlay h1 {
  font-size: 48px;
  margin-bottom: 10px;
  color: white;
}

.overlay h2 {
  font-size: 32px;
  margin-bottom: 10px;
  color: white;
}

.overlay p {
  font-size: 18px;
  margin-bottom: 30px;
  color: white;
}

.heart{
    width: 80px;
    height: 80px;
}


.search-section {
  text-align: center;
  padding: 50px;
  
}

.search-section h1 {
  font-size: 48px;
  color: hotpink;
  margin-bottom: 10px;
}

.search-section h2 {
  font-size: 32px;
  margin-bottom: 10px;
}

.search-section p {
  font-size: 18px;
  margin-bottom: 30px;
}

.search-box {
  display: flex;
  gap: 50px;
  justify-content: center;
  flex-wrap: wrap;
  background: black;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  width: 900px;
  height: 100px;
}

.search-box label {
  display: flex;
  flex-direction: column;
  font-size: 14px;
  color: white;
}

.search-box select {
  padding: 8px;
  border-radius: 20px;
  border: 1px solid #ccc;
  margin-top: 5px;
}

.search-box button {
  background: hotpink;
  color: #fff;
  border: none;
  padding: 10px 25px;
  font-size: 16px;
  border-radius: 20px;
  cursor: pointer;
  align-self: flex-end;
}

button a{
  text-decoration: none;
  color: #fff;
}

.search-box button:hover {
  background: deeppink;
}

.phones{
    width: 300px;
    height: 400px;
    margin-right: px;
}

.step {
  max-width: 250px;
  text-align: center;
}

.week{
    text-align: center;
    margin-top: 2em;
}
.week h4{
    font-size: 16px;
    font-family: serif;
    font-weight: 600;
    color: #c61d61;
}
.week p{
    margin-top: 15px;
    font-family: serif;
    font-weight: 600;
    font-size: 24px;
    
}
.reg{
    margin-top: 4em;
    margin-left: 50px;
    display: flex;
    justify-content: space-around;
}
.register{
    margin-left: 120px;
}
.gas{
    font-size: 16px;
    font-family: serif;
    font-weight: 600px;
    
}
.goat{
    font-size: 16px;
    font-family: serif;
    font-weight: 600px;
    margin-top: 10px;
}

.icon-1 {
  font-size: 30px; /* smaller size */
  color: hotpink;
  margin-bottom: -50px;
  
}
.con{
    font-size: 30px; /* smaller size */
  color: hotpink;
  margin-top: 5em;
}

.gate{
    font-size: 13px;
    font-family: serif;
    font-weight: 500px;
    margin-top: 10px;
}
.good{
    font-size: 13px;
    font-family: serif;
    font-weight: 500px;
    margin-top: 10px;
}

.match-1{
    margin-right: 130px;
}
.come{
  width: 100px;
  height: 100px;
  margin-top: 50px;
  margin-left: 120px;
}

html {
    scroll-behavior: smooth;
}

/* body {
  margin: 0;
  font-family: Arial, sans-serif;
} */

</style>

    <title>Document</title>
</head>
<body>
  <section id="About Us">
    <div class="about"> 
        <div class="about-text">
        <h2>About us</h2> 
        <h1>Love Made Simple, Connections<br> Made Real.</h1> 
        <p> Finding love should be simple, secure, and exciting. Our platform is<br> designed to connect like-minded individuals, fostering genuine<br> relationships that last. With advanced search, user-friendly features, and<br> a commitment to privacy, we make your dating journey effortless.<br> Whether you're looking for friendship, romance, or a lifelong partner,<br> we're here to help you every step of the way. Start exploring and let<br> meaningful connections unfold! </p> 
        </div> 
        <div class="about-image">
            <div class="circle"></div> 
            <!-- Replace couple.png with your actual image filename --> 
            <img src="couple-image.png" alt="Couple holding hearts"> 
            
            </div> 
        </div>
        <section id="register">
          <div class="ero"> 
            <div class="overlay"> 
                <img src="logo-2.svg" class="logo" alt="">
                
                <h2>Find Match Now!</h2> 
                <p>Where Connections Blossom! Your perfect match is just a click away.</p> 
                <img src="heart.png" class="heart" alt="">
                
                <form class="search-box"> 
                    <label> Looking for: 
                        <select name="lookingFor"> 
                            <option value="all">All</option> 
                            <option value="friendship">Friendship</option> 
                            <option value="romance">Romance</option> 
                            <option value="partner">Lifelong Partner</option> 
                        </select>
                    </label> 
                    <label> Age (From): 
                        <select name="ageFrom"> 
                            <!-- Age options 18–50 --> 
                            <option value="18">18</option> 
                            <option value="19">19</option> 
                            <option value="20">20</option> 
                            <option value="21">21</option> 
                            <option value="22">22</option> 
                            <option value="23">23</option> 
                            <option value="24">24</option> 
                            <option value="25">25</option> 
                            <option value="26">26</option> 
                            <option value="27">27</option> 
                            <option value="28">28</option> 
                            <option value="29">29</option> 
                            <option value="30">30</option> 
                            <option value="31">31</option> 
                            <option value="32">32</option> 
                            <option value="33">33</option> 
                            <option value="34">34</option> 
                            <option value="35">35</option> 
                            <option value="36">36</option> 
                            <option value="37">37</option> 
                            <option value="38">38</option> 
                            <option value="39">39</option> 
                            <option value="40">40</option> 
                            <option value="41">41</option> 
                            <option value="42">42</option> 
                            <option value="43">43</option> 
                            <option value="44">44</option> 
                            <option value="45">45</option> 
                            <option value="46">46</option> 
                            <option value="47">47</option> 
                            <option value="48">48</option> 
                            <option value="49">49</option> 
                            <option value="50">50</option> 
                        </select> 
                    </label> 
                    <label> Age (To): 
                        <select name="ageTo"> 
                            <!-- Age options 18–50 --> 
                            <option value="18">18</option> 
                            <option value="19">19</option> 
                            <option value="20">20</option> 
                            <option value="21">21</option> 
                            <option value="22">22</option> 
                            <option value="23">23</option> 
                            <option value="24">24</option> 
                            <option value="25">25</option> 
                            <option value="26">26</option> 
                            <option value="27">27</option> 
                            <option value="28">28</option> 
                            <option value="29">29</option> 
                            <option value="30">30</option> 
                            <option value="31">31</option> 
                            <option value="32">32</option> 
                            <option value="33">33</option> 
                            <option value="34">34</option> 
                            <option value="35">35</option> 
                            <option value="36">36</option> 
                            <option value="37">37</option> 
                            <option value="38">38</option> 
                            <option value="39">39</option> 
                            <option value="40">40</option> 
                            <option value="41">41</option> 
                            <option value="42">42</option> 
                            <option value="43">43</option> 
                            <option value="44">44</option> 
                            <option value="45">45</option> 
                            <option value="46">46</option> 
                            <option value="47">47</option> 
                            <option value="48">48</option> 
                            <option value="49">49</option> 
                            <option value="50">50</option> 
                        </select> 
                    </label> 
                    <button type="submit"><a href="login.php">Search</a></button> 
                </form>
            </div> 
            </div>
        </section>
        
        </section>
        <section class="work">
            <div class="week">
                <h4>
                    How It Works
                </h4>
                <p>Discover, Connect, Grow: A Guide to Creating Meaningful Bonds</p>
            </div>
            <div class="reg">
                <div class="register step">
                    <i class="fa-solid fa-user-plus icon-1"></i>
                    <h4 class="gas">Register</h4> 
                    <p class="good">Sign up in just a few simple steps and become part of a vibrant community looking for meaningful connections.</p>
                    
                    
                        <i class="fa-solid fa-id-card con"></i>
                        <h4 class="goat">Create a Profile</h4> 
                    <p class="gate">Showcase your personality by adding photos and sharing your interests to help others get to know you better.</p> 
                </div>

                
                <div class="phone"> 
                    <img src="bg-hug.png" class="phones" alt="Phone with couple"> 
                </div>
                <div class="match-1 step">
                    <i class="fa-solid fa-heart icon-1" id="fat"></i> 
                    <h4 class="gas">Find The Match</h4> 
                    <p class="good">Explore potential matches based on compatibility, shared interests, and preferences.</p> 
                
                
                    <i class="fa-solid fa-comments con"></i> 
                    <h4 class="goat">Initiate Conversation</h4> 
                    <p class="gate">Take the first step by sending a message and start building a connection that could turn into something special!</p>
                </div>

                

            </div>
        </div>
    <!-- your feature content here -->
</section>


</body>
</html>