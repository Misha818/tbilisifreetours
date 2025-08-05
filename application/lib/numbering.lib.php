<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');

/**
 * numbering_lib class
 */
class numbering_lib {

/**
 * Library object for working with 
 * libraries in this class
 * 
 * @var object
 * @access private
 */ 
 private $lib;

/**
 * Class constructor
 * 
 * @access public
 * @return void
 */ 
 public function __construct() {
	$this->lib = lib::instance();
 } // end of func __construct
 
/**
 * Class destructor
 * 
 * @access public
 * @return void
 */ 
 public function __destruct() {
	
 } // end of func __destruct  
 
/**
 * Return ????????????? from array 
 *
 * @access private
 * @param integer $num1
 * @param integer $num2
 * @exc array $exc
 * @return array
 */
 	private function check_exc($num1, $num2, $exc='') {
	$num1 = intval($num1);
	$num2 = intval($num2);
		$max = max($num1, $num2);
		$min = min($num1, $num2);
		$ret1 = array();
		$i=0;
		
		if (is_array($exc)) {
			$exc = array_map('intval', array_filter($exc, 'is_numeric'));
		}
		while($max >= $min) {
			$ret1[$i] = $max;
			$i++;
			$max--;
		}
		return array_diff($ret1, $exc);
	} // end of func check exc
	
	
 /**
 * Return difference from array 
 *
 * @access public
 * @param integer $num1
 * @param integer $num2
 * @param array $num_arr
 * @param array $exc
 * @return array/bool
 */
 	public function difference($num1='',$num2='',$num_arr=NULL,$exc=NULL) {
		if(!empty($num1)&&!empty($num2)) {
			if(!ctype_digit($num1) || !ctype_digit($num2)) {
				//	return 'First or second value not numeric';
				//	break;
				return false;
			}
		} elseif(is_array($num_arr)) {
			$num_arr2 = array_filter($num_arr,'ctype_digit');

			print_r($num_arr2);
			//			if(count($num_arr)>0) return false;
			$num1 = array_filter($num_arr,'is_numeric');
			$num2 = array_filter($num_arr,'is_numeric');
			
			if(!is_numeric($num1) || !is_numeric($num2)) {
				//	return 'First or second value in array not numeric';
				//	break;
				return false;
			}
			
			$num1 = min($num1);
			$num2 = max($num2);
		}

		$num1 = intval($num1);
		$num2 = intval($num2);
		
		$ret1 = $this->check_exc($num1,$num2,$exc);
		return $ret1;
	} // end of func difference
 
 	
 /**
 * Return difference count from array 
 *
 * @access public
 * @param integer $num1
 * @param integer $num2
 * @param array $num_arr
 * @param array $exc
 * @return int/bool
 */
 	public function diffcount($num1 = '', $num2 = '', $num_arr = array(), $exc = array()) {
		
		$diff = $this->difference($num1, $num2, $num_arr, $exc);
		
		if (!is_array($diff)) {
			return false;
		}
		
		return count($diff);
		
	} // end of func difference count
 
 
 
/* End of class numbering_lib */ 
}

/* End of file */
?>