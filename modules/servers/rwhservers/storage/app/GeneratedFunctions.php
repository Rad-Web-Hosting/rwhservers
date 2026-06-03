<?php
use RWH\ProductsReseller\Server\rwhservers\Submodules\SubmoduleController;

function rwhservers_start($params)
{
	return SubmoduleController::call("start", $params);
}
function rwhservers_stop($params)
{
	return SubmoduleController::call("stop", $params);
}
function rwhservers_reboot($params)
{
	return SubmoduleController::call("reboot", $params);
}
function rwhservers_powerOff($params)
{
	return SubmoduleController::call("powerOff", $params);
}
function rwhservers_details($params)
{
	return SubmoduleController::call("details", $params);
}
function rwhservers_graphs($params)
{
	return SubmoduleController::call("graphs", $params);
}
function rwhservers_noVncConsole($params)
{
	return SubmoduleController::call("noVncConsole", $params);
}
function rwhservers_getInfo($params)
{
	return SubmoduleController::call("getInfo", $params);
}
