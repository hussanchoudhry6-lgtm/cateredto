<?php

class UsersBookings extends  Eloquent {

	protected $fillable = ['user_id', 'booking_id', 'created_at', 'updated_at'];
} 