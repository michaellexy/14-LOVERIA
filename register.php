<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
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

.search-box button:hover {
  background: deeppink;
}

html {
    scroll-behavior: smooth;
}

</style>
    <title>Document</title>
</head>
<body>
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
                        < name="ageTo"> 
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
                    </div> 
                    </label> 
                    <button type="submit">Search</button> 
                </form>
            </div> 
        </div>
    </section>
</body>
</html>