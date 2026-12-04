<?php
/**
 Copyright 2026 Myers Enterprises II

 Licensed under the Apache License, Version 2.0 (the "License");
 you may not use this file except in compliance with the License.
 You may obtain a copy of the License at

 http://www.apache.org/licenses/LICENSE-2.0

 Unless required by applicable law or agreed to in writing, software
 distributed under the License is distributed on an "AS IS" BASIS,
 WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 See the License for the specific language governing permissions and
 limitations under the License.
*/

$count = 0;
$props = [];
$langs = [];
$tools = [];
$matches = [];
$edittypes = [
    '!^wbsetclaim-create:!' => 0,
    '!^wbcreateclaim!' => 0, // no : because matches 5 actions
    '!^wbeditentity-statements-single-property-add:!' => 0,
    '!^wbsetlabel-add:!' => -1,
    '!^wbsetdescription-add:!' => -2,
    '!^wbsetaliases-add:!' => -3,
    '!^wbsetaliases-set:!' => -3,
    '!^wbsetsitelink-add!' => -4, // no : because matches multiple actions
    '!^wbmergeitems-from:!' => -5,
    '!^add-form:!' => -6,
    '!^wbeditentity-create-form!' => -6,
    '!^add-form-representations:!' => -7,
    '!^add-form-grammatical-features:!' => -8,
    '!^add-sense:!' => -9,
    '!^wbeditentity-create-sense!' => -9,
    '!^add-sense-glosses:!' => -10,
    '!^wbsetreference-add:!' => -11,
    '!^wbsetreference:!' => -11,
    '!^wbsetqualifier-add:!' => -12,
    '!^wbsetlabel-set:!' => -13,
    '!^wbsetlabeldescriptionaliases:!' => -13,
    '!^wbsetdescription-set:!' => -14,
    '!^wbremoveclaims-remove:!' => -15,
    '!^wbeditentity-statements-single-property-remove:!' => -15,
    '!^wbeditentity-statements-multiple-properties-remove:!' => -15,
    '!^wbsetclaim-update:!' => -16,
    '!^wbeditentity-statements-single-property-update:!' => -16,
    '!^wbeditentity-statements-multiple-properties-update:!' => -16,
    '!^undo:!' => -17,
    '!^wbeditentity-create:!' => -18,
    '!^wbeditentity-create-item:!' => -18,
    '!^wbeditentity-create-property:!' => -18,
    '!^wbeditentity:!' => -18,
    '!^special-create-item:!' => -18,
    '!^special-create-property:!' => -18,
    '!^wbcreate-new:!' => -18,
    '!^wbeditentity-update!' => -19, // no : because matches multiple actions
    '!^wbsetsitelink-remove:!' => -20,
    '!^wbsetdescription-remove:!' => -21,
    '!^wbsetaliases-remove:!' => -22,
    '!^restore:!' => -23,
    '!^wbsetlabel-remove:!' => -24,
    '!^wbsetsitelink-set!' => -25, // no : because matches multiple actions
    '!^wbremovereferences!' => -26, // no : because matches multiple actions
    '!^wbsetaliases-update:!' => -27,
    '!^wbsetreference-set:!' => -28,
    '!^wbsetclaim-update-references:!' => -28,
    '!^wbsetclaim-update-qualifiers:!' => -29,
    '!^wbsetqualifier-update:!' => -29,
    '!^update-form-grammatical-features:!' => -30,
    '!^update-form-representations:!' => -30,
    '!^update-form-elements:!' => -30,
    '!^remove-form:!' => -31,
    '!^set-form-representations:!' => -32,
    '!^remove-form-representations:!' => -33,
    '!^remove-form-grammatical-features:!' => -34,
    '!^remove-sense:!' => -35,
    '!^update-sense-glosses:!' => -36,
    '!^set-sense-glosses:!' => -36,
    '!^update-sense-elements:!' => -36,
    '!^remove-sense-glosses:!' => -37,
    '!^wbremovequalifiers!' => -38, // no : because matches multiple actions
    '!^wbeditentity-create-lexeme!' => -39,
    '!^wblmergelexemes-from:!' => -40,
    '!^wbsetclaim-update-rank!' => -41,
    '!^entityschema-summary-newschema-nolabel!' => -42,
    '!^entityschema-summary-update !' => -43,
    '!^entityschema-summary-update-schema-text!' => -44,
    '!^entityschema-summary-update-schema-namebadge!' => -45,
    '!^entityschema-summary-update-schema-label!' => -46,
    '!^entityschema-summary-update-schema-description!' => -47,
    '!^entityschema-summary-update-schema-aliases!' => -48,
    '!^entityschema-summary-undo!' => -49,
    '!^entityschema-summary-restore!' => -50,
    '!^wbeditentity-statements-multiple-properties-add:!' => -51
];

DEFINE('EVENT_ENTITY', 2); // string (revision)
DEFINE('EVENT_TYPE', 3); // string (create)
DEFINE('EVENT_TIMESTAMP', 4); // string
DEFINE('EVENT_COMMENT', 5); // string
DEFINE('EVENT_USER_ID', 6); // bigint
DEFINE('EVENT_USER_IS_PERMANENT', 21); // boolean
DEFINE('REVISION_IS_IDENTITY_REVERTED', 72); // boolean
DEFINE('REVISION_TAGS', 77); // array<string>

DEFINE('FIELD_COUNT', 78);

/* wbsetlabel-add:1|he */
/* wbsetdescription-add:1|yo */
/* wbsetaliases-add:1|sv */
/* wbsetsitelink-add:1|nlwikinews */

$hndl = fopen('changetags.tsv', 'r');
$tool_list = [];

while (! feof($hndl)) {
    $buffer = rtrim(fgets($hndl), "\n");
    if (empty($buffer)) continue;
    $parts = explode("\t", $buffer);
    
    $tool_list[$parts[1]] = $parts[0];
}

fclose($hndl);

$hndl = fopen('php://stdin', 'r');

while (! feof($hndl)) {
    $buffer = rtrim(fgets($hndl), "\n");
	if (empty($buffer)) continue;
	$buffer = explode("\t", $buffer);
	
	if (count($buffer) != FIELD_COUNT) {
	    echo "Field count != " . FIELD_COUNT . "\n";
	    exit;
	}
	
	if ($buffer[EVENT_ENTITY] != 'revision') continue;
	if ($buffer[EVENT_TYPE] != 'create') continue;
	if ($buffer[REVISION_IS_IDENTITY_REVERTED] == 'true') continue;
	
	preg_match('!^\d\d(\d\d)-(\d\d)!', $buffer[EVENT_TIMESTAMP], $matches);
	$timestamp = $matches[1] . $matches[2];
	
	$userid = $buffer[EVENT_USER_ID];
	if ($buffer[EVENT_USER_IS_PERMANENT] != 'true') $userid = '0'; // anonymous edit
	
	if (! preg_match('!^/\\* ([^\n]+)!', $buffer[EVENT_COMMENT], $matches)) { // non-standard comment
	    // Tool
	    $tags = explode(',', $buffer[REVISION_TAGS]);
	    
	    $toolid = 0;
	    
	    foreach ($tags as $tag) {
	        if (isset($tool_list[$tag])) {
	            $toolid = $tool_list[$tag];
	            break;
	        }
	    }
	    
	    if (! isset($tools[$toolid])) $tools[$toolid] = [];
	    if (! isset($tools[$toolid][$timestamp])) $tools[$toolid][$timestamp] = ['u' => [], 'c' => 0];
	    
	    $tools[$toolid][$timestamp]['c'] += 1;
	    $tools[$toolid][$timestamp]['u'][$userid] = true;
	    
	    continue;
	}
	
    if (++$count % 10000000 == 0) echo "Processed " . number_format($count) . "\n";
	$comment = $matches[1];

	foreach ($edittypes as $edittype => $typevalue) {
	    if (preg_match($edittype, $comment)) {
			if ($typevalue === 0) {
			    if (! preg_match('!\\[\\[Property:P(\d+)!', $comment, $matches)){
			        if (! preg_match('!^wbcreateclaim:1 \\*/ p(\d+)!', $comment, $matches)) break;
			    }

				$typevalue = $matches[1];
			}

			$key = "a$typevalue"; // don't want a numeric key

			if (! isset($props[$key])) $props[$key] = [];
			if (! isset($props[$key][$timestamp])) $props[$key][$timestamp] = ['u' => [], 'c' => 0];
			
			$multiplier = 1;

			if ($typevalue === -3 || $typevalue === -22 || $typevalue === -27) { // can have multiple alias changes per edit
			    preg_match('!^([a-z\-]+)\s*(:\s*(.*?)\s*)?\\*/!', $comment, $matches);

			    $args = isset($matches[3]) ? explode('|', $matches[3]) : [];

			    if (isset($args[0])) {
			        $multiplier = intval($args[0]);
			    }
			}

			$props[$key][$timestamp]['c'] += $multiplier;
			$props[$key][$timestamp]['u'][$userid] = true;
			
			// Lang
			
			if ($typevalue === -1 || $typevalue === -2 || $typevalue === -3 || $typevalue === -4) {
			    $lang = '';

			    if ($typevalue == -4) {
			        if (preg_match('!\\|([a-z]{2,3})wiki!', $comment, $matches)) {
			            $lang = $matches[1];
			        }
			    } else {
			        if (preg_match('!\\|([a-z]{2,3}(?:-[a-z]+)*)!', $comment, $matches)) {
			            $lang = $matches[1];
			        }
			    }

			    if (! empty($lang)) {
			        if (! isset($langs[$lang])) $langs[$lang] = [];
			        if (! isset($langs[$lang][$timestamp])) $langs[$lang][$timestamp] = ['u' => [], 'c' => 0];
			        
			        $langs[$lang][$timestamp]['c'] += $multiplier;
			        $langs[$lang][$timestamp]['u'][$userid] = true;
			    }
			}
			
			break;
	    }
	}
	
	// Tool
	$tags = explode(',', $buffer[REVISION_TAGS]);
	
	$toolid = 0;
	
	foreach ($tags as $tag) {
	    if (isset($tool_list[$tag])) {
	        $toolid = $tool_list[$tag];
	        break;
	    }
	}
	
	if (! isset($tools[$toolid])) $tools[$toolid] = [];
	if (! isset($tools[$toolid][$timestamp])) $tools[$toolid][$timestamp] = ['u' => [], 'c' => 0];
	
	$tools[$toolid][$timestamp]['c'] += 1;
	$tools[$toolid][$timestamp]['u'][$userid] = true;
}

echo "Processed " . number_format($count) . "\n";

fclose($hndl);

$curmonth = date('ym');

$hndl = fopen('navelgazerhistory.tsv', 'w');

foreach ($props as $key => $months) {
    $key = substr($key, 1);
    
    foreach ($months as $timestamp => $totals) {
        if ($timestamp == $curmonth) continue;
        $usertotal = count($totals['u']);
        $monthtotal = $totals['c'];
        fwrite($hndl, "P\t$key\t$timestamp\t$usertotal\t$monthtotal\n");
    }
}

foreach ($langs as $lang => $months) {
    foreach ($months as $timestamp => $totals) {
        if ($timestamp == $curmonth) continue;
        $usertotal = count($totals['u']);
        $monthtotal = $totals['c'];
        fwrite($hndl, "L\t$lang\t$timestamp\t$usertotal\t$monthtotal\n");
    }
}

foreach ($tools as $toolid => $months) {
    foreach ($months as $timestamp => $totals) {
        if ($timestamp == $curmonth) continue;
        $usertotal = count($totals['u']);
        $monthtotal = $totals['c'];
        fwrite($hndl, "T\t$toolid\t$timestamp\t$usertotal\t$monthtotal\n");
    }
}

fclose($hndl);
exit;
