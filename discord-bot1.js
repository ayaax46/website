const Discord = require("discord.js");
const client = new Discord.Client();
client.on("ready", () => console.log("Bot 1 Online!"));
client.login("BOT_TOKEN_HERE");
