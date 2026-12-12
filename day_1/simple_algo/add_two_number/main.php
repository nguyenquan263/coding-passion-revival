<?php

//Definition for a singly-linked list.
class ListNode
{
    public $val = 0;
    public $next = null;
    function __construct($val = 0, $next = null)
    {
        $this->val = $val;
        $this->next = $next;
    }
}

class Solution
{

    /**
     * @param ListNode $l1
     * @param ListNode $l2
     * @return ListNode
     */
    function addTwoNumbers($l1, $l2)
    {
        // extract the linked list to a number first.

        $num1 = 0;
        while ($l1->val != null) {
            if ($num1 == 0)
            {
                $num1 = $l1->val;
            }
            $num1 = $num1 * 10 + $l1->val;
            
            $l1 = $l1->next;
        }

        $num2 = 0;
        while ($l1->val != null) {
            if ($num2 == 0)
            {
                $num2 = $l1->val;
            }
            $num2 = $num2 * 10 + $l1->val;
           
            $l2 = $l2->next;
        }

        // reverse the number as the problem said.
        $num1Reverse = 0;
        while ($num1 != 0)
        {
            if ($num1Reverse == 0)
            {
                $num1Reverse = $num1 % 10;
            }
            $num1Reverse = $num1Reverse * 10 + ($num1 % 10);

            $num1 = $num1 / 10;
        }

        $num2Reverse = 0;
        while ($num2 != 0)
        {
            if ($num2Reverse == 0)
            {
                $num2Reverse = $num2 % 10;
            }
            $num2Reverse = $num2Reverse * 10 + ($num2 % 10);

            $num2 = $num2 / 10;
        }

        $resultNum = $num1Reverse + $num2Reverse;

        $resultNumArr = null;
        while ($resultNum != 0)
        {
            array_push($resultNumArr, ($resultNum % 10));
            $resultNum = $resultNum / 10;
        }

        $dummy = new ListNode();
        $tail = $dummy;
        foreach ($resultNumArr as $digit) {
            $tail->next = new ListNode($digit);
            $tail = $tail->next;
        }

        return $dummy->next ?? new ListNode(0);
    }
}
?>