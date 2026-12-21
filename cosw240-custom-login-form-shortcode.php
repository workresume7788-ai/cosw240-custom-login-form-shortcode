<?php
/**
*Plugin Name: Custom Login Form Shortcode
*Description: A lightweight WordPress plugin providing a front-end user login form via the [signin] shortcode.
*Version: 1.0.0
*Author: A.Havaeji
*/
if(!defined("ABSPATH"))
 exit;
add_shortcode("signin","Sign_in_Form");
function Sign_in_Form()
{	
	if(is_user_logged_in())
	 return '	
	<p style="background-color:whitesmoke; text-align:center">'.wp_get_current_user()->user_login.', You signed in!</p>'	
	;
	return	
	'
	<link rel="stylesheet" href="'.get_stylesheet_directory_uri().'/FontAwesome/css/all.min.css">	
	<style>	
	@font-face{
		font-family: "playfair";
		src: url('.get_stylesheet_directory_uri().'/fonts/playfair-display-latin-wght-normal.woff2);
		font-display: swap; 
	}
	@font-face{
		font-family: "inter";
		src: url('.get_stylesheet_directory_uri().'/fonts/inter-latin-wght-normal.woff2);		
		font-display: swap; 
	}
	.outer{
		opacity:0;
		height:0;
		overflow:hidden;
		transition: all 0.2s;
	}
	.outer:target{
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: flex-start;
		position: sticky;
		top:0;		
		width: 100vw;
		height: 60vh;
		opacity: 1;	
		overflow: auto;	
		z-index:1;
		border: none;
		outline: none;			
	}
	.outer a{
		position: relative;
	}
	.outer a img{
		position: absolute;
		left: -200px;	
		top: 40px;	
		z-index: 1;
	}
	@media(max-width:900px){
	  .outer a img{
	    left: -75px;
		top: 35px;
	  }
	}
	.inner{
		display: flex;
		flex-direction: column;  		
		background-color: rgba(255,255,255,0.5);
		width: 30vw;
		padding: 5vh 5vw;
		padding-bottom:0;
		border-radius: 10px;
		box-shadow: 0 10px 50px rgba(195, 192, 192, 0.845);
		backdrop-filter: blur(5px);
		gap: 10px;	
	}
	.inner h1{
		font-family: "playfair", sans-serif;
		font-size: 1.5rem;
		display: flex;
		flex-direction: column; 
		align-items:center; 				
		gap: 10px;
		margin: 0 50px 10px 50px;
	}	
	.inner h1 i{
		color: blueviolet;
	}	
	.inner .input{
		font-family: "inter",sans-serif;
		position: relative;
		padding-left: 0px;    
		border: 1px solid #a6a4a4;    
		border-radius: 5px;     
	}	
	.inner	.input input{
		font: inherit;
		width: 90%;    
		padding: 25px 10px 10px 5px;
		outline: none;
		border: none;
		background-color: transparent;
	}
	.inner .input label{
		position: absolute;
		top: 20px;
		left: 10px;  
		transition: top 0.5s ease;    
		color: #666;            
	}	
	.inner	.input input:focus~label, .inner .input input:valid+label{
		top: 5px;
		font-size: 10px;
	}	
	.inner	.input i{
		position: absolute;
		top: 15px;
		right: 10px;
		color: #666;
		cursor: pointer;
	}	
	.inner div{
		width: 100%;
	}	
	.inner div button{
		font-family: inter;
		display: flex;
		justify-content: center;
		width: 100%;
		padding: 10px;
		gap: 2px;
		background-color: blueviolet;
		color: white;
		border-radius: 5px;
		margin-top: 0;    
		cursor: pointer;
	}	
	.inner button i{
		margin-top: 2px;
	}
	.blueviolet{
		color: blueviolet !important;
	}	
	.shortcode-link{
	    display: flex;
		justify-content: center;
		gap: 2px;
		text-decoration: none;
		background-color: blueviolet;
		color: white;
		padding: 5px 10px;
		border-radius: 5px;
		width: 10%;
		margin-left: 10px;
	}	
	.shortcode-link i{
	    margin-top:4px;
	}
	</style>
	<script>
	window.document.addEventListener("DOMContentLoaded",function()
	{
	 window.document.getElementById("eye").onclick=function()
	  {
	  var pass=document.getElementById("password");
	  var eyeIcon=document.getElementById("eye");
	  eyeIcon.classList.toggle("fa-eye");
	  eyeIcon.classList.toggle("fa-eye-slash");	  
	  eyeIcon.classList.toggle("blueviolet");
	  if(eyeIcon.classList.contains("fa-eye"))
	   pass.type="password";	   	   
	  else
	   pass.type="text";	   	  
	  }	  
	  ///////////////////////////////////
	  /*window.document.getElementsByClassName("inner")[0].onsubmit=function()
	  {
	   window.document.getElementsByName("inputHidden")[0].value=window.location.href;
	  }*/
	})	
	 </script>
	 <div>
	 <a href="#shortcode-target" class="shortcode-link">Sign in<i class="fa-solid fa-right-to-bracket"></i></a>
	 </div> 
	 <div class="outer" id="shortcode-target">  
	 <a href="#unreal-anchor"><img src="'.get_stylesheet_directory_uri().'/images/xmark.png"></a>  
	 <form class="inner" method="post">
	  <h1><i class="fa-solid fa-lock"></i>Sign In Form</h1>
	  <div class="input">    
	   <input type="text" id="username" required="required" autofocus name="log"><label for="username">UserName</label>
	  </div>
	  <div class="input">
	   <input type="password" id="password" required name="pwd"><label for="password">PassWord</label><i id="eye" class="fa-solid fa-eye"></i>
	  </div>
	  <div>	  
	  <input type="hidden" name="inputHidden" value="'.$_SERVER["REQUEST_URI"].'"><button id="submit">Sign in<i class="fa-solid fa-right-to-bracket"></i></button>	  
	  </div>
	 </form>
	</div>'
	;
}
//////////////////////////
add_action("init","Sign_in_Func");
function Sign_in_Func()
{		
	if(isset($_POST["inputHidden"]))
	 if(is_wp_error(wp_signon()))
	  wp_die("You entered incorrect username or password. Please try again.<a href='$_POST[inputHidden]'>Back To Previous Page</a>");	  	  		  	  
	 else{
		header("location:$_POST[inputHidden]");
        exit();
	  }
   }