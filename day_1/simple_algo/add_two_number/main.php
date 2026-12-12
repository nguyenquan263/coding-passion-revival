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
        $dummy = new ListNode();
        $tail = $dummy;
        $carry = 0;

        while ($l1 !== null || $l2 !== null || $carry != 0)
        {
            $sum = $carry;

            if ($l1 !== null)
            {
                $sum = $sum + $l1->val;
                $l1 = $l1->next;
            }

            if ($l2 !== null)
            {
                $sum = $sum + $l2->val;
                $l2 = $l2->next;
            }

            $tail->next = new ListNode($sum % 10);
            $tail = $tail->next;

            $carry = intdiv($sum, 10);
        }

        return $dummy->next;
    }
}
?>
