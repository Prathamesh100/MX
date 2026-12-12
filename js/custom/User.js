// JavaScript Document

//user manager new
function UserManagerValidation()
{

	var username		= document.getElementById('username');
	var password		= document.getElementById('password');
	var confirmpassword	= document.getElementById('confirmpassword');
	

		if(username.value.trim()!='')
		{
			if(password.value.trim()!='')
			{
				if(password.value.trim()==confirmpassword.value.trim())
				{
					if(UserRole.value !=-1)
					{
						return true;
					}
					else
					{
					toastr.error("Select User Role!");
					UserRole.focus();
					return false;
					}
				}
				else
				{
					toastr.error("Password does not match!");
					confirmpassword.focus();
					return false;
				}
			}
			else
			{
				toastr.error("Enter Password!");
				password.focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter Username!");
			username.focus();
			return false;
		}
	}
	



//change password
function ChangePasswordValidation()
{
	var password		= document.getElementById('newpassword');
	var OldpasswordCheck= document.getElementById('OldpasswordCheck');
	var oldpassword		= document.getElementById('oldpassword');
	var confirmpassword	= document.getElementById('confirmpassword');

	
	if(oldpassword.value.trim()!='')
	{
		if(oldpassword.value==OldpasswordCheck.value)
		{
			if(password.value.trim()!='')
			{
				if(confirmpassword.value!='')
				{
				
					if(password.value==confirmpassword.value)
					{
						
						return true;
						
					}
					else
					{
					toastr.error('Password does not match!');
					confirmpassword.focus();
					return false;
					}
				}
				else
				{
				toastr.error('Enter Confirm password');
				confirmpassword.focus();
				return false;
				}
			}	
			else
			{
			toastr.error('Enter New Password!');
			password.focus();
			return false;
			}
		}
		else
		{
			toastr.error('Incorrect Old password');
			oldpassword.focus();
			return false;
		}
	}
	else
	{
		toastr.error('Enter old Password!');
		oldpassword.focus();
		return false;
	}
}






//Reset password

function ResetPasswordValidation()
{
	var password		= document.getElementById('newpassword');
	var confirmpassword	= document.getElementById('confirmpassword');
	
		if(newpassword.value.trim()!='')
		{
			if(newpassword.value.trim()==confirmpassword.value.trim())
			{	
				return true;
			}
				
			else
			{
				toastr.error("Password does not match!");
				confirmpassword.focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter New Password!");
			password.focus();
			return false;
		}
}
	

