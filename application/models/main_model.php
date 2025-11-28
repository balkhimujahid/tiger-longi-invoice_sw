<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Main_model extends CI_Model {

    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
	
	function __callSelect($tbl , $choice=NULL)
	{
		$this->db->from ($tbl);
	    
		if($choice != NULL)
		{
			if(array_key_exists('where',$choice))
			{
				$w = $choice['where'];
				//print_r($choice['where']); die;
				foreach($w as $k => $v)
				{
					$this->db->where($k,$v);  
				}
			}
		}
		return $query=$this->db->get();  
	}
	
	// Insert Record Funtion
	function __callInsert($tbl , $record)
	{
		$this->db->insert($tbl, $record);
		return $this->db->insert_id();
	}
	
	function __callUpdate($tbl, $choice, $record)
	{
		$this->db->where($choice);  
		$this->db->update($tbl, $record);
		return $this->db->affected_rows();
	}
	function __callMultiupdate($tbl,$fid,$choice, $record)
	{
		$this->db->where_in($fid,$choice);
		$this->db->update($tbl, $record);
		return $this->db->affected_rows();
	}
	
	
	function __callDelete($tbl, $choice)
	{
		$this->db->where($choice);  
		$this->db->delete($tbl);
		return $this->db->affected_rows();
	}
	function __callMultidelete($tbl,$fid,$choice)
	{
		$this->db->where_in($fid,$choice);
		$this->db->delete($tbl);
		return $this->db->affected_rows();
	}
	
	function __callMasterquery($query)
	{
		$result = $this->db->query($query);
		return $result;
	}

	function __callJoin($tbl1,$tbl1_fld,$tbl2,$tbl2_fld,$choice=NULL)	
	{
		$this->db->select('*');    
		$this->db->from($tbl1);
		$this->db->join($tbl2, $tbl1.'.'.$tbl1_fld.' = '.$tbl2.'.'.$tbl2_fld);
		if($choice != NULL)
		{
			if(array_key_exists('where',$choice))
			{
				$w = $choice['where'];
				//print_r($choice['where']); die;
				foreach($w as $k => $v)
				{
					$this->db->where($k,$v);  
				}
			}
		}
		return $query = $this->db->get();
	}
	
	function __callView($tbl,$choice=NULL)	
	{
		$this->db->select('*');    
		$this->db->from($tbl);
		//$this->db->join($tbl2, $tbl1.'.'.$tbl1_fld.' = '.$tbl2.'.'.$tbl2_fld);
		if($choice != NULL)
		{
			if(array_key_exists('where',$choice))
			{
				$w = $choice['where'];
				//print_r($choice['where']); die;
				foreach($w as $k => $v)
				{
					$this->db->where($k,$v);  
				}
			}
		}
		return $query = $this->db->get();
	}
	
	// Pagination Working 
	public function pagination($pageReload,$cp,$pagenum)
	{
		for($i=$cp ; $i<=($cp+4); $i++)
		{
			$prevlabel = "&laquo; Prev";
			$nextlabel = "Next &raquo;";
				
			//Previous Button
			if($i == $cp)
			{
				if($cp == 1)
					 echo "<ul class='pagination'><li><a style='cursor: initial;'>$prevlabel </a></li></ul>";			 	
				else
					echo "<ul class='pagination'><li><a href=".$pageReload."page=". ($cp-1) ."> $prevlabel </a></li></ul>";
			}
			//Numbering
			if($i != $cp)
			{
				if($i<=$pagenum)
					echo "<ul class='pagination'><li><a href='".$pageReload."page=$i'> $i </a></li></ul>";
			}
			else
			{
				 if($cp == 2)
				{
					for($j=$cp-1 ; $j<$cp ; $j++)
						echo "<ul class='pagination'><li><a href='".$pageReload."page=$j'> $j </a></li></ul>";					
				}
				if($cp == 3)
				{
					for($j=$cp-2 ; $j<$cp ; $j++)
						echo "<ul class='pagination'><li><a href='".$pageReload."page=$j'> $j </a></li></ul>";					
				}
				if($cp == 4)
				{
					for($j=$cp-3 ; $j<$cp ; $j++)
						echo "<ul class='pagination'><li><a href='".$pageReload."page=$j'> $j </a></li></ul>";					
				}	
				if($cp > 4)
				{
					for($j=$cp-4 ; $j<$cp ; $j++)
						echo "<ul class='pagination'><li><a href='".$pageReload."page=$j'> $j </a></li></ul>";					
				}		
				echo  "<ul class='pagination'><li><a>$i</a></li></ul>";
			}
			
			//Next Button
			if($i == ($cp+4))
			{
				 if($cp < $pagenum)
					 echo "<ul class='pagination'><li><a href=".$pageReload."page=". ($cp+1) ."> $nextlabel </a></li></ul>";
				 else
					echo "<ul class='pagination'><li><a style='cursor: initial;'>$nextlabel </a></li></ul>";
					
			}
			
		} // Loop ending
	}// Function close
	
}