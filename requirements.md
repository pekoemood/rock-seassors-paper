# 作るもの
じゃんけんゲーム

# 要素
- ぐー
- ちょき
- パー
- CPU
- プレイヤー
- 入力
- 勝敗判定
- 引き分け
- 勝ち
- 負け
- 結果
- 終了判定


# 処理フロー
1. プレイヤーはぐー、ちょき、ぱーを選ぶ
2. cpuはランダムに手を選ぶ
3. プレイヤーとCPUの手から勝敗判定する
4. 引き分けの場合は再度１に戻る
5. 勝敗が決まったら表示
6. 続けるか確認、続ける場合は１に戻る
7. 終了を選択したら終わり

# クラス
## Domain
enums State case rock, scissors, paper
Cpu randomChoice()@return State
Player ChoiceHand(int $number)
Rule isWin(State $player, State $cpu), isLose(State $player, State $cpu), isDraw(State $player, State $cpu)

## Application
Game gameStart(),　gameDraw(), gameResult(), gameContinue()

## Presentation
Input readNumber()@return State
View choiceHandView(), drawView(), resultView(), continueView()